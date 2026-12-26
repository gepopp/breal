<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Mail\ContactRequestConfirmedMail;
use App\Mail\NewContactRequestAdminMail;
use App\Models\ContactRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_starts_empty(): void
    {
        Livewire::test(ContactForm::class)
            ->assertSet('data.firstname', '')
            ->assertSet('data.email', '')
            ->assertSet('data.message', '')
            ->assertSet('data.terms', false);
    }

    private function validContactForm(): Testable
    {
        return Livewire::test(ContactForm::class)
            ->set('address', false)
            ->set('data.subject', 'Anfrage')
            ->set('data.firstname', 'Max')
            ->set('data.lastname', 'Mustermann')
            ->set('data.email', 'max@gmail.com')
            ->set('data.phone', '+43 123 456789')
            ->set('data.message', 'Text.')
            ->set('data.terms', true);
    }

    public function test_submission_with_address_creates_contact_request_and_sends_both_mails_at_once(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('data.subject', 'Anfrage Wohnung')
            ->set('data.firstname', 'Max')
            ->set('data.lastname', 'Mustermann')
            ->set('data.email', 'max@gmail.com')
            ->set('data.phone', '+43 123 456789')
            ->set('data.message', 'Bitte um Infos.')
            ->set('data.address', 'Testgasse 1, 1010 Wien')
            ->set('data.terms', true)
            ->call('submitWithAddress')
            ->assertHasNoErrors()
            ->assertSet('is_sent', true);

        $this->assertDatabaseHas('contact_requests', [
            'email' => 'max@gmail.com',
            'address' => 'Testgasse 1, 1010 Wien',
        ]);

        // Found without removing the scopes: the inquiry counts as received and shows up in the admin area.
        $this->assertSame('max@gmail.com', ContactRequest::query()->sole()->email);

        Mail::assertQueued(NewContactRequestAdminMail::class, fn (NewContactRequestAdminMail $mail) => $mail->hasTo(ContactForm::RECIPIENT));
        Mail::assertQueued(ContactRequestConfirmedMail::class, fn (ContactRequestConfirmedMail $mail) => $mail->hasTo('max@gmail.com'));
        Mail::assertQueuedCount(2);
    }

    public function test_submission_without_address_is_allowed_when_disabled(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('address', false)
            ->set('data.subject', 'Anfrage')
            ->set('data.firstname', 'Max')
            ->set('data.lastname', 'Mustermann')
            ->set('data.email', 'max@gmail.com')
            ->set('data.phone', '+43 123 456789')
            ->set('data.message', 'Text.')
            ->set('data.terms', true)
            ->call('submitWithoutAddress')
            ->assertHasNoErrors()
            ->assertSet('is_sent', true);

        $this->assertDatabaseHas('contact_requests', [
            'email' => 'max@gmail.com',
            'address' => null,
        ]);
    }

    public function test_address_is_required_when_submitting_with_address(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('data.subject', 'Anfrage')
            ->set('data.firstname', 'Max')
            ->set('data.lastname', 'Mustermann')
            ->set('data.email', 'max@gmail.com')
            ->set('data.phone', '+43 123 456789')
            ->set('data.message', 'Text.')
            ->set('data.address', null)
            ->set('data.terms', true)
            ->call('submitWithAddress')
            ->assertHasErrors(['data.address' => 'required']);

        $this->assertDatabaseCount('contact_requests', 0);
        Mail::assertNothingQueued();
        Mail::assertNothingSent();
    }

    public function test_confirmation_route_dispatches_admin_and_user_mails_with_contact_request(): void
    {
        Mail::fake();

        $contactRequest = ContactRequest::create([
            'subject' => 'Anfrage',
            'firstname' => 'Max',
            'lastname' => 'Mustermann',
            'email' => 'max@gmail.com',
            'phone' => '+43 123 456789',
            'message' => 'Hallo',
            'address' => 'Testgasse 1, 1010 Wien',
            'token' => 'the-token',
        ]);

        $url = URL::signedRoute('confirm', [
            'id' => $contactRequest->id,
            'token' => 'the-token',
        ]);

        $this->get($url)->assertOk();

        $this->assertNotNull(
            ContactRequest::withoutGlobalScopes()->find($contactRequest->id)->verified_at
        );

        Mail::assertSent(
            NewContactRequestAdminMail::class,
            fn (NewContactRequestAdminMail $mail) => $mail->contactRequest->is($contactRequest)
                && $mail->contactRequest->address === 'Testgasse 1, 1010 Wien'
                && $mail->hasTo(ContactForm::RECIPIENT)
        );

        Mail::assertQueued(
            ContactRequestConfirmedMail::class,
            fn (ContactRequestConfirmedMail $mail) => $mail->contactRequest->is($contactRequest)
                && $mail->hasTo('max@gmail.com')
        );
    }

    public function test_the_plain_text_message_is_stored_as_escaped_html_with_its_line_breaks(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('data.subject', 'Anfrage')
            ->set('data.firstname', 'Max')
            ->set('data.lastname', 'Mustermann')
            ->set('data.email', 'max@gmail.com')
            ->set('data.phone', '+43 123 456789')
            ->set('data.message', 'Guten Tag,
bitte um Infos.

<script>alert(1)</script>')
            ->set('data.address', 'Testgasse 1, 1010 Wien')
            ->set('data.terms', true)
            ->call('submitWithAddress')
            ->assertHasNoErrors();

        $this->assertSame(
            '<p>Guten Tag,<br>
bitte um Infos.</p><p>&lt;script&gt;alert(1)&lt;/script&gt;</p>',
            ContactRequest::withoutGlobalScopes()->sole()->message,
        );
    }

    public function test_the_homepage_does_not_load_the_rich_text_editor(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('/flux/editor.min.js', $html);
        $this->assertStringNotContainsString('/flux/editor.css', $html);
    }

    public function test_save_stores_temporary_file_and_ignores_client_supplied_path(): void
    {
        Mail::fake();
        Storage::fake('tmp-for-tests');
        Storage::fake(ContactRequest::UPLOAD_DISK);

        Storage::disk('tmp-for-tests')->put('livewire-tmp/safe.png', 'SAFE-CONTENT');

        $this->validContactForm()
            ->set('uploads', [[
                'tmpFilename' => 'safe.png',
                'name' => 'foto.png',
                'path' => base_path('composer.json'),
                'extension' => 'png',
                'size' => 999999,
            ]])
            ->call('submitWithoutAddress')
            ->assertHasNoErrors()
            ->assertSet('is_sent', true);

        $media = ContactRequest::withoutGlobalScopes()->firstOrFail()->getMedia('uploads');

        $this->assertCount(1, $media);
        $this->assertSame(strlen('SAFE-CONTENT'), (int) $media->first()->size);
    }

    public function test_save_rejects_path_traversal_in_temporary_filename(): void
    {
        Mail::fake();
        Storage::fake('tmp-for-tests');
        Storage::fake(ContactRequest::UPLOAD_DISK);

        $this->validContactForm()
            ->set('uploads', [[
                'tmpFilename' => '../../../../etc/passwd',
                'name' => 'evil',
            ]])
            ->call('submitWithoutAddress')
            ->assertHasErrors('uploads')
            ->assertSet('is_sent', false);

        $this->assertDatabaseCount('contact_requests', 0);
        Mail::assertNothingQueued();
    }

    public function test_save_rejects_non_array_upload_entry(): void
    {
        Mail::fake();

        $this->validContactForm()
            ->set('uploads', [123])
            ->call('submitWithoutAddress')
            ->assertHasErrors(['uploads.0'])
            ->assertSet('is_sent', false);

        $this->assertDatabaseCount('contact_requests', 0);
        Mail::assertNothingQueued();
    }

    public function test_confirmation_route_rejects_invalid_token(): void
    {
        Mail::fake();

        $contactRequest = ContactRequest::create([
            'subject' => 'Anfrage',
            'firstname' => 'Max',
            'lastname' => 'Mustermann',
            'email' => 'max@gmail.com',
            'phone' => '+43 123 456789',
            'message' => 'Hallo',
            'token' => 'the-token',
        ]);

        $url = URL::signedRoute('confirm', [
            'id' => $contactRequest->id,
            'token' => 'wrong-token',
        ]);

        $this->get($url)->assertStatus(401);

        Mail::assertNothingQueued();
        Mail::assertNothingSent();
    }
}
