<?php

namespace App\Livewire;

use App\Enums\CompaniesEnum;
use App\Mail\ContactRequestConfirmedMail;
use App\Mail\NewContactRequestAdminMail;
use App\Models\ContactRequest;
use App\Services\Turnstile;
use App\Settings\PagesSettings;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;
use Throwable;

class ContactForm extends Component
{
    const RECIPIENT = 'office@bereal-immobilien.at';

    public bool $is_sent = false;

    public bool $sidebar = true;

    /**
     * A damage report needs the address and a phone number for queries; a general inquiry needs neither.
     */
    public bool $damageReport = false;

    /**
     * The business area (name of CompaniesEnum) of the page the form is on.
     */
    public string $company = '';

    public array $uploads = [];

    /**
     * Set by the Turnstile widget in the browser.
     */
    public string $turnstileToken = '';

    public array $data = [
        'subject' => '',
        'firstname' => '',
        'lastname' => '',
        'email' => '',
        'phone' => '',
        'message' => '',
        'company' => null,
        'terms' => false,
        'address' => null,
    ];

    /**
     * @param  string  $subject  Prefilled subject, e.g. the FAQ question the inquiry is about.
     */
    public function mount(string $subject = '')
    {
        // A form that is loaded lazily is mounted in a later request (the Livewire update route), where the
        // route no longer tells the area; the page passes it in then.
        if ($this->company === '') {
            $this->company = CompaniesEnum::getByRoute();
        }

        if ($subject !== '') {
            $this->data['subject'] = Str::limit($subject, 255, '');
        }
    }

    public function getValidationAttributes()
    {
        return [
            'data.subject' => __('contact.validation.attributes.subject'),
            'data.firstname' => __('contact.validation.attributes.firstname'),
            'data.lastname' => __('contact.validation.attributes.lastname'),
            'data.email' => __('contact.validation.attributes.email'),
            'data.phone' => __('contact.validation.attributes.phone'),
            'data.message' => __('contact.validation.attributes.message'),
            'data.terms' => __('contact.validation.attributes.terms'),
            'data.address' => __('contact.validation.attributes.address'),
            'uploads.*' => __('contact.validation.attributes.file'),
            'uploads' => __('contact.validation.attributes.files'),
        ];
    }

    public function rules()
    {
        return [
            'data.subject' => [$this->damageReport ? 'required' : 'nullable', 'string', 'max:255'],
            'data.firstname' => ['required', 'string', 'max:255'],
            'data.lastname' => ['required', 'string', 'max:255'],
            'data.email' => ['required', 'string', 'email:rfc,dns', 'max:255'],
            'data.phone' => [$this->damageReport ? 'required' : 'nullable', 'string', 'max:255'],
            'data.message' => ['required', 'string'],
            'data.terms' => ['required', 'accepted'],
            'data.address' => [$this->damageReport ? 'required' : 'nullable', 'string', 'max:255'],
            'uploads' => ['nullable', 'array', 'max:5'],
            'uploads.*' => ['array'],
            'uploads.*.tmpFilename' => ['required', 'string', 'max:255'],
            'uploads.*.name' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Visitors of the Makler look for a property, so they have no address to give.
     */
    public function asksForAddress(): bool
    {
        return $this->damageReport || $this->company !== CompaniesEnum::Makler->name;
    }

    public function save()
    {
        $data = $this->validate();

        $files = $this->resolveUploads($data['uploads'] ?? []);

        if ($files === null) {
            return;
        }

        $passed = Turnstile::passes($this->turnstileToken, request()->ip());

        // A token works only once: the widget fetches a new one for the next try.
        $this->turnstileToken = '';
        $this->dispatch('turnstile-reset');

        if (! $passed) {
            $this->addError('save', __('contact.form.spam_check_failed'));

            return;
        }

        $data['data']['company'] = CompaniesEnum::tryFrom($this->company)?->name ?? CompaniesEnum::Hausverwaltung->name;
        $data['data']['token'] = Str::uuid();
        $data['data']['locale'] = app()->getLocale();
        $data['data']['verified_at'] = now();

        unset($data['data']['terms']);

        $data['data']['message'] = $this->messageAsHtml($data['data']['message']);

        // The phone column does not allow null.
        $data['data']['phone'] = trim((string) $data['data']['phone']);
        $data['data']['subject'] = trim((string) $data['data']['subject']) ?: null;
        $data['data']['address'] = $this->asksForAddress() ? (trim((string) $data['data']['address']) ?: null) : null;

        $request = ContactRequest::create($data['data']);

        try {
            foreach ($files as ['file' => $file, 'name' => $name]) {
                // The temporary file is copied, not moved: the visitor needs it again if sending fails.
                $media = $request->addMedia($file->getRealPath())
                    ->preservingOriginal()
                    ->usingName($name)
                    ->toMediaCollection('uploads', ContactRequest::UPLOAD_DISK);

                // The private disk does not throw, so a failed write would go unnoticed.
                if (! Storage::disk(ContactRequest::UPLOAD_DISK)->exists($media->getPathRelativeToRoot())) {
                    throw new RuntimeException("Upload {$name} was not stored on the private disk.");
                }
            }

            // Queued, so that the visitor does not wait until the attachments are handed to the mail service.
            Mail::to(self::RECIPIENT)->queue(new NewContactRequestAdminMail($request));
        } catch (Throwable $exception) {
            report($exception);

            $this->discard($request);
            $this->addError('save', __('contact.form.send_failed'));

            return;
        }

        // The office has the inquiry by now, so a problem with the copy for the visitor is only logged.
        rescue(fn () => Mail::to($request->email)->queue(new ContactRequestConfirmedMail($request)));

        foreach ($files as ['file' => $file]) {
            $file->delete();
        }

        $this->reset('data', 'uploads');

        $this->is_sent = true;
    }

    /**
     * The message is typed as plain text, but the mails and the admin editor show it as HTML: the text is
     * escaped, blank lines become paragraphs and single line breaks become <br>.
     */
    private function messageAsHtml(string $message): string
    {
        $paragraphs = preg_split('/\R{2,}/', trim(str_replace("\r\n", "\n", $message)));

        return collect($paragraphs)
            ->map(fn (string $paragraph): string => '<p>'.nl2br(e(trim($paragraph)), false).'</p>')
            ->implode('');
    }

    /**
     * Removes a request that could not be completed, so that no half saved request stays behind.
     */
    private function discard(ContactRequest $request): void
    {
        try {
            $request->forceDelete();
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Shown while the form is loaded lazily; keeps the room the form needs so that nothing below it jumps.
     */
    public function placeholder(): string
    {
        return '<div class="min-h-[52rem]" aria-busy="true"></div>';
    }

    /**
     * The temporary files of all uploads, or null (with an error on the form) when one of them is gone, e.g. because
     * the form was open for more than a day: a request must not be sent without a file the visitor attached.
     *
     * @param  array<array{tmpFilename: string, name: string}>  $uploads
     * @return list<array{file: TemporaryUploadedFile, name: string}>|null
     */
    private function resolveUploads(array $uploads): ?array
    {
        $files = [];

        foreach ($uploads as $upload) {
            $file = $this->resolveTemporaryUpload($upload['tmpFilename']);

            if ($file === null) {
                $this->addError('uploads', __('contact.form.upload_missing', ['name' => $upload['name']]));

                return null;
            }

            $files[] = ['file' => $file, 'name' => $upload['name']];
        }

        return $files;
    }

    /**
     * Resolve a client-supplied temporary upload reference back to a real file
     * inside Livewire's temporary upload directory. The client-supplied path is
     * never trusted; only the bare filename is used, guarding against attackers
     * pushing arbitrary filesystem paths into the modeled uploads array.
     */
    private function resolveTemporaryUpload(string $tmpFilename): ?TemporaryUploadedFile
    {
        if ($tmpFilename === '' || basename($tmpFilename) !== $tmpFilename) {
            return null;
        }

        $file = TemporaryUploadedFile::createFromLivewire($tmpFilename);

        return $file->exists() ? $file : null;
    }

    public function render(PagesSettings $pagesSettings)
    {
        return view('livewire.contact-form', ['pagesSettings' => $pagesSettings, 'turnstileSiteKey' => Turnstile::siteKey()]);
    }
}
