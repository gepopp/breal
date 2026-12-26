<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Mail\NewContactRequestAdminMail;
use App\Models\ContactRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

/**
 * When the storage or the mail service is degraded the form must not hang until the web server answers 504: the
 * visitor gets a message and no half saved request stays behind.
 */
class ContactFormFailureTest extends TestCase
{
    use RefreshDatabase;

    private const TEMPORARY_FILE = 'livewire-tmp/plan-upload.txt';

    private function filledForm(array $uploads = []): Testable
    {
        return Livewire::test(ContactForm::class)
            ->set('data.subject', 'Anfrage')
            ->set('data.firstname', 'Max')
            ->set('data.lastname', 'Mustermann')
            ->set('data.email', 'max@gmail.com')
            ->set('data.phone', '+43 123 456789')
            ->set('data.message', 'Bitte um Infos.')
            ->set('data.address', 'Testgasse 1, 1010 Wien')
            ->set('data.terms', true)
            ->set('uploads', $uploads);
    }

    private function useLocalPrivateDisk(string $root): void
    {
        config(['filesystems.disks.'.ContactRequest::UPLOAD_DISK => ['driver' => 'local', 'root' => $root, 'throw' => false]]);
    }

    /**
     * A file in Livewire's temporary upload directory, as the upload box hands it to the form.
     *
     * @return array{tmpFilename: string, name: string}
     */
    private function upload(): array
    {
        Storage::fake('tmp-for-tests');
        Storage::disk('tmp-for-tests')->put(self::TEMPORARY_FILE, 'content');

        return ['tmpFilename' => basename(self::TEMPORARY_FILE), 'name' => 'plan.txt'];
    }

    public function test_a_failing_mail_service_shows_a_message_and_keeps_no_request(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('mail service down'));

        $this->filledForm()
            ->call('submitWithAddress')
            ->assertHasErrors('save')
            ->assertSet('is_sent', false);

        $this->assertSame(0, ContactRequest::withoutGlobalScopes()->count());
    }

    public function test_an_upload_that_cannot_be_stored_shows_a_message_and_keeps_no_request(): void
    {
        Mail::fake();

        // A file where the storage root should be: nothing can be written.
        $blocked = tempnam(sys_get_temp_dir(), 'blocked');
        $this->useLocalPrivateDisk($blocked);

        $this->filledForm([$this->upload()])
            ->call('submitWithAddress')
            ->assertHasErrors('save')
            ->assertSet('is_sent', false);

        $this->assertSame(0, ContactRequest::withoutGlobalScopes()->count());
        Mail::assertNothingQueued();
        Mail::assertNothingSent();
    }

    public function test_a_stored_upload_still_sends_the_office_mail(): void
    {
        Mail::fake();

        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'private-'.uniqid();
        $this->useLocalPrivateDisk($root);

        $this->filledForm([$this->upload()])
            ->call('submitWithAddress')
            ->assertHasNoErrors()
            ->assertSet('is_sent', true);

        $this->assertSame(1, ContactRequest::withoutGlobalScopes()->count());
        $this->assertSame(1, ContactRequest::withoutGlobalScopes()->first()->getMedia('uploads')->count());
        Mail::assertQueued(NewContactRequestAdminMail::class);
        $this->assertFalse(Storage::disk('tmp-for-tests')->exists(self::TEMPORARY_FILE));
    }

    public function test_a_second_try_after_a_failed_mail_still_has_the_attachment(): void
    {
        Storage::fake(ContactRequest::UPLOAD_DISK);
        $form = $this->filledForm([$this->upload()]);

        $mailer = Mail::getFacadeRoot();
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('mail service down'));
        $form->call('submitWithAddress')->assertHasErrors('save')->assertSet('is_sent', false);
        $this->assertSame('content', Storage::disk('tmp-for-tests')->get(self::TEMPORARY_FILE));

        Mail::swap($mailer);
        Mail::fake();
        $form->call('submitWithAddress')->assertHasNoErrors()->assertSet('is_sent', true);

        $media = ContactRequest::withoutGlobalScopes()->sole()->getMedia('uploads')->sole();
        $this->assertSame(strlen('content'), (int) $media->size);
        Mail::assertQueued(NewContactRequestAdminMail::class);
    }

    public function test_a_temporary_file_that_is_gone_is_named_and_nothing_is_sent(): void
    {
        Mail::fake();
        $form = $this->filledForm([$this->upload()]);

        // The whole directory, because Livewire creates a missing temporary file anew while tests run.
        Storage::disk('tmp-for-tests')->deleteDirectory('livewire-tmp');

        $form->call('submitWithAddress')
            ->assertHasErrors('uploads')
            ->assertSee(__('contact.form.upload_missing', ['name' => 'plan.txt']))
            ->assertSet('is_sent', false);

        $this->assertSame(0, ContactRequest::withoutGlobalScopes()->count());
        Mail::assertNothingQueued();
    }

    public function test_the_message_is_shown_in_the_form(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('mail service down'));

        $this->filledForm()
            ->call('submitWithAddress')
            ->assertSee(__('contact.form.send_failed'));
    }
}
