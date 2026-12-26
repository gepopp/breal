<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Mail\NewContactRequestAdminMail;
use App\Models\ContactRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * The contact form is protected by Cloudflare Turnstile instead of a confirmation link.
 */
class TurnstileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Http::preventStrayRequests();
        config(['services.turnstile' => ['site_key' => 'the-site-key', 'secret_key' => 'the-secret-key']]);
    }

    private function filledForm(string $token = 'the-token'): Testable
    {
        return Livewire::test(ContactForm::class)
            ->set('data.subject', 'Anfrage')
            ->set('data.firstname', 'Max')
            ->set('data.lastname', 'Mustermann')
            ->set('data.email', 'max@gmail.com')
            ->set('data.phone', '+43 123 456789')
            ->set('data.message', 'Text.')
            ->set('data.address', 'Testgasse 1, 1010 Wien')
            ->set('data.terms', true)
            ->set('turnstileToken', $token);
    }

    private function assertNothingSent(): void
    {
        $this->assertSame(0, ContactRequest::withoutGlobalScopes()->count());
        Mail::assertNothingOutgoing();
    }

    public function test_a_genuine_token_sends_the_form(): void
    {
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

        $this->filledForm()->call('save')->assertHasNoErrors()->assertSet('is_sent', true);

        Http::assertSent(fn (Request $request): bool => $request['secret'] === 'the-secret-key' && $request['response'] === 'the-token');
        Mail::assertQueued(NewContactRequestAdminMail::class);
    }

    public function test_a_refused_token_sends_nothing_and_a_new_one_is_requested(): void
    {
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false, 'error-codes' => ['timeout-or-duplicate']])]);

        $this->filledForm()->call('save')
            ->assertHasErrors('save')
            ->assertSee(__('contact.form.spam_check_failed'))
            ->assertSet('is_sent', false)
            ->assertSet('data.message', 'Text.')
            ->assertSet('turnstileToken', '')
            ->assertDispatched('turnstile-reset');

        $this->assertNothingSent();
    }

    public function test_a_missing_token_sends_nothing(): void
    {
        Http::fake();

        $this->filledForm('')->call('save')->assertHasErrors('save');

        Http::assertNothingSent();
        $this->assertNothingSent();
    }

    public function test_an_invalid_form_does_not_use_up_the_token(): void
    {
        Http::fake();

        $this->filledForm()->set('data.message', '')->call('save')
            ->assertHasErrors('data.message')
            ->assertSet('turnstileToken', 'the-token');

        Http::assertNothingSent();
    }

    public function test_no_inquiry_is_lost_when_cloudflare_is_not_available(): void
    {
        Http::fake(fn () => throw new ConnectionException('timeout'));
        $this->filledForm()->call('save')->assertHasNoErrors()->assertSet('is_sent', true);
    }

    public function test_no_inquiry_is_lost_when_cloudflare_answers_with_an_error(): void
    {
        Http::fake(['challenges.cloudflare.com/*' => Http::response('', 503)]);
        $this->filledForm()->call('save')->assertHasNoErrors()->assertSet('is_sent', true);
    }

    public function test_the_form_works_without_keys_and_shows_no_widget(): void
    {
        config(['services.turnstile.secret_key' => null]);
        Http::fake();

        $this->filledForm('')->assertDontSeeHtml('x-data="turnstile')->call('save')->assertHasNoErrors()->assertSet('is_sent', true);
        Http::assertNothingSent();
    }

    public function test_the_page_has_the_site_key_but_neither_the_secret_nor_cloudflares_script(): void
    {
        $html = $this->get('/kontakt')->assertOk()->getContent();

        $this->assertStringContainsString("turnstile('the-site-key')", $html);
        $this->assertStringNotContainsString('the-secret-key', $html);
        $this->assertStringNotContainsString('<script src="https://challenges.cloudflare.com', $html);
    }
}
