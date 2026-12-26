<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactRequestResource\Pages\EditContactRequest;
use App\Livewire\ContactForm;
use App\Mail\ContactRequestConfirmedMail;
use App\Mail\NewContactRequestAdminMail;
use App\Models\ContactRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * A general inquiry needs only name, e-mail and message; a damage report also phone, address and subject.
 */
class ContactFormFieldsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    /**
     * @param  array<string, mixed>  $parameters
     */
    private function shortForm(array $parameters = []): Testable
    {
        return Livewire::test(ContactForm::class, $parameters)
            ->set('data.firstname', 'Max')
            ->set('data.lastname', 'Mustermann')
            ->set('data.email', 'max@gmail.com')
            ->set('data.message', 'Bitte um Infos.')
            ->set('data.terms', true);
    }

    public function test_a_general_inquiry_needs_no_phone_address_or_subject(): void
    {
        $this->shortForm()->call('save')->assertHasNoErrors()->assertSet('is_sent', true);

        $request = ContactRequest::query()->sole();
        $this->assertSame('', $request->phone);
        $this->assertNull($request->address);
        $this->assertNull($request->subject);
        Mail::assertQueued(NewContactRequestAdminMail::class, 1);
        Mail::assertQueued(ContactRequestConfirmedMail::class, 1);
    }

    public function test_name_e_mail_message_and_consent_stay_required(): void
    {
        Livewire::test(ContactForm::class)->call('save')
            ->assertHasErrors(['data.firstname', 'data.lastname', 'data.email', 'data.message', 'data.terms'])
            ->assertHasNoErrors(['data.phone', 'data.address', 'data.subject']);

        $this->assertDatabaseCount('contact_requests', 0);
    }

    public function test_a_damage_report_needs_phone_address_and_subject(): void
    {
        $form = $this->shortForm(['damageReport' => true])->call('save')
            ->assertHasErrors(['data.phone' => 'required', 'data.address' => 'required', 'data.subject' => 'required']);
        $this->assertDatabaseCount('contact_requests', 0);

        $form->set('data.phone', '+43 1 234 56 78')->set('data.address', 'Testgasse 1/4, 1010 Wien')->set('data.subject', 'Rohrbruch')
            ->call('save')->assertHasNoErrors()->assertSet('is_sent', true);
        $this->assertDatabaseHas('contact_requests', ['address' => 'Testgasse 1/4, 1010 Wien', 'subject' => 'Rohrbruch']);
    }

    public function test_an_address_given_in_a_general_inquiry_is_kept(): void
    {
        $this->shortForm()->set('data.address', 'Testgasse 1, 1010 Wien')->call('save')->assertHasNoErrors();

        $this->assertDatabaseHas('contact_requests', ['address' => 'Testgasse 1, 1010 Wien']);
    }

    public function test_only_the_makler_form_does_not_ask_for_an_address(): void
    {
        $this->get('/kontakt')->assertSee('wire:model="data.address"', false);
        $this->get('/technik/kontakt')->assertSee('wire:model="data.address"', false);
        $this->get('/makler/kontakt')->assertSee('wire:model="data.message"', false)->assertDontSee('wire:model="data.address"', false);

        $this->shortForm(['company' => 'Makler'])->set('data.address', 'x')->call('save')->assertHasNoErrors();
        $this->assertNull(ContactRequest::query()->sole()->address);
    }

    public function test_mails_without_phone_and_subject_have_no_empty_lines_or_links(): void
    {
        $this->shortForm(['company' => 'Makler'])->call('save');
        $request = ContactRequest::query()->sole();

        $office = new NewContactRequestAdminMail($request);
        $office->assertHasSubject('Kontaktanfrage Makler');
        $office->assertDontSeeInHtml('tel:', false);
        $office->assertSeeInHtml('Bitte um Infos.');
        (new ContactRequestConfirmedMail($request))->assertSeeInHtml('Bitte um Infos.');
    }

    public function test_an_inquiry_without_phone_and_address_can_be_saved_in_the_admin_area(): void
    {
        $this->shortForm()->call('save');
        $request = ContactRequest::query()->sole();
        $this->actingAs(User::factory()->create(['admin' => true]));

        Livewire::test(EditContactRequest::class, ['record' => $request->id])
            ->fillForm(['address' => 'Testgasse 1/4, 1010 Wien', 'phone' => null])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(['Testgasse 1/4, 1010 Wien', ''], [$request->fresh()->address, $request->fresh()->phone]);
    }
}
