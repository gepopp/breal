<?php

namespace App\Mail;

use App\Models\ContactRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class NewContactRequestAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Total size of the attached files in bytes. The mail itself gets about a third larger (base64), and many mail
     * servers refuse mails above 20 to 25 MB; files beyond the limit are only linked.
     */
    public const MAX_ATTACHMENT_BYTES = 10 * 1024 * 1024;

    /**
     * Create a new message instance.
     */
    public function __construct(public ContactRequest $contactRequest)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->contactRequest->subject ?: trim('Kontaktanfrage '.$this->contactRequest->company),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.new-contact-request-admin-mail',
            with: ['attachedUploads' => $this->attachedUploads()],
        );
    }

    /**
     * Text of a visitor for the markdown view: characters with a meaning in markdown become entities, so that a file
     * name cannot add links or formatting to the mail.
     */
    public static function markdownText(string $text): string
    {
        return preg_replace_callback('/[\\\\`*_~\[\]()!]/', fn (array $match): string => '&#'.ord($match[0]).';', e($text));
    }

    /**
     * The uploads that fit into the mail, in the order they were sent; a file that does not fit is skipped.
     *
     * @return Collection<int, Media>
     */
    private function attachedUploads(): Collection
    {
        $total = 0;

        return $this->contactRequest->getMedia('uploads')
            ->filter(function (Media $upload) use (&$total): bool {
                if ($total + $upload->size > self::MAX_ATTACHMENT_BYTES) {
                    return false;
                }

                $total += $upload->size;

                return true;
            })
            ->values();
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return $this->attachedUploads()
            ->map(fn ($media) => Attachment::fromStorageDisk($media->disk, $media->getPathRelativeToRoot())
                ->as(ContactRequest::uploadName($media))
                ->withMime($media->mime_type))
            ->all();
    }
}
