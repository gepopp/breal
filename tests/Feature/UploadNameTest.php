<?php

namespace Tests\Feature;

use App\Mail\ContactRequestConfirmedMail;
use App\Mail\NewContactRequestAdminMail;
use App\Models\ContactRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Tests\TestCase;

/**
 * Uploads are stored under a random name; the mails show the name the visitor gave the file.
 */
class UploadNameTest extends TestCase
{
    use RefreshDatabase;

    private function requestWithUpload(string $name): ContactRequest
    {
        Storage::fake(ContactRequest::UPLOAD_DISK);

        return $this->storeUpload($name);
    }

    /**
     * The real disk in a temporary folder: a faked one has no signed links.
     */
    private function useTemporaryUploadFolder(): void
    {
        config(['filesystems.disks.'.ContactRequest::UPLOAD_DISK.'.root' => sys_get_temp_dir().DIRECTORY_SEPARATOR.'private-'.uniqid()]);
        Storage::forgetDisk(ContactRequest::UPLOAD_DISK);
    }

    private function storeUpload(string $name): ContactRequest
    {
        $contactRequest = ContactRequest::create([
            'subject' => 'Anfrage', 'firstname' => 'Max', 'lastname' => 'Mustermann', 'email' => 'max@gmail.com',
            'phone' => '+43 123 456789', 'message' => 'Hallo', 'token' => 'the-token', 'verified_at' => now(),
        ]);

        $this->addUpload($contactRequest, $name);

        return $contactRequest->fresh();
    }

    private function addUpload(ContactRequest $contactRequest, string $name): void
    {
        $contactRequest->addMediaFromString('content')
            ->usingFileName('zQU6uv4rnYvK.pdf')
            ->usingName($name)
            ->toMediaCollection('uploads', ContactRequest::UPLOAD_DISK);
    }

    public function test_both_mails_and_the_attachment_show_the_original_name(): void
    {
        $contactRequest = $this->requestWithUpload('Plan_Top 4 (1).pdf');
        $officeMail = new NewContactRequestAdminMail($contactRequest);

        $officeMail->assertSeeInHtml('>Plan_Top 4 (1).pdf</a>', false);
        $officeMail->assertSeeInText('Plan_Top 4 (1).pdf');
        $this->assertSame(['Plan_Top 4 (1).pdf'], array_map(fn ($attachment) => $attachment->as, $officeMail->attachments()));

        (new ContactRequestConfirmedMail($contactRequest))->assertSeeInHtml('>Plan_Top 4 (1).pdf</a>', false);
    }

    public function test_a_file_name_cannot_add_a_link_or_markup_to_the_office_mail(): void
    {
        $html = (new NewContactRequestAdminMail($this->requestWithUpload('x](http://evil.test) [Rechnung](http://evil.test) <b>y</b>.pdf')))->render();

        $this->assertStringNotContainsString('href="http://evil.test', $html);
        $this->assertStringNotContainsString('href="http: evil.test', $html);
        $this->assertStringNotContainsString('<b>y', $html);
        $this->assertStringContainsString('Rechnung', $html);
    }

    public function test_a_download_through_the_mail_link_gets_the_original_name(): void
    {
        $this->useTemporaryUploadFolder();

        $upload = $this->storeUpload('Rechnung März (1).pdf')->getFirstMedia('uploads');
        $url = $upload->getTemporaryUrl(now()->addHour());

        $response = $this->get($url)->assertOk()->assertStreamedContent('content');

        $this->assertStringContainsString("filename*=utf-8''Rechnung%20M%C3%A4rz%20%281%29.pdf", $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('sandbox', $response->headers->get('Content-Security-Policy'));

        $this->get(strtok($url, '?'))->assertForbidden();
    }

    public function test_the_file_links_on_the_solved_page_work_for_a_limited_time(): void
    {
        $this->useTemporaryUploadFolder();
        $contactRequest = $this->storeUpload('Plan (1).pdf');

        $html = $this->get(URL::signedRoute('solve', ['request' => $contactRequest->id, 'token' => 'the-token']))
            ->assertOk()
            ->assertSee('Plan (1).pdf')
            ->getContent();

        $this->assertSame(1, preg_match('#href="([^"]*/private-uploads/[^"]+)"#', $html, $matches));
        $url = html_entity_decode($matches[1]);

        $response = $this->get($url)->assertOk()->assertStreamedContent('content');
        $this->assertStringContainsString('Plan (1).pdf', $response->headers->get('Content-Disposition'));

        $this->travel(7)->days();
        $this->get($url)->assertForbidden();
    }

    public function test_files_beyond_the_size_limit_are_only_linked_in_the_office_mail(): void
    {
        $contactRequest = $this->requestWithUpload('eins.pdf');
        foreach (['zwei.pdf', 'drei.pdf', 'klein.pdf'] as $name) {
            $this->addUpload($contactRequest, $name);
        }
        Media::query()->where('name', '!=', 'klein.pdf')->update(['size' => 4.5 * 1024 * 1024]);

        $mail = new NewContactRequestAdminMail($contactRequest->fresh());

        $this->assertSame(['eins.pdf', 'zwei.pdf', 'klein.pdf'], array_map(fn ($attachment) => $attachment->as, $mail->attachments()));
        $mail->assertSeeInHtml('>drei.pdf</a> (nur als Link)', false);
        $mail->assertDontSeeInHtml('>eins.pdf</a> (nur als Link)', false);
        $mail->assertSeeInHtml('Backend');
    }

    public function test_the_office_mail_has_no_link_hint_when_all_files_are_attached(): void
    {
        (new NewContactRequestAdminMail($this->requestWithUpload('eins.pdf')))->assertDontSeeInHtml('nur als Link');
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function names(): array
    {
        return [
            'original name' => ['Rechnung März.pdf', 'a1b2.pdf', 'Rechnung März.pdf'],
            'extension in other case' => ['FOTO.JPG', 'a1b2.jpg', 'FOTO.JPG'],
            'other extension than the stored file' => ['rechnung.exe', 'a1b2.pdf', 'rechnung.exe.pdf'],
            'no extension (older uploads)' => ['foto', 'foto.jpg', 'foto.jpg'],
            'path and line break' => ["../../etc\r\nBcc: x.pdf", 'a1b2.pdf', '.. .. etc Bcc  x.pdf'],
            'empty' => ['', 'a1b2.pdf', 'a1b2.pdf'],
        ];
    }

    #[DataProvider('names')]
    public function test_the_name_is_safe_to_use_as_a_file_name(string $name, string $storedName, string $expected): void
    {
        $this->assertSame($expected, ContactRequest::uploadName(new Media(['name' => $name, 'file_name' => $storedName])));
    }
}
