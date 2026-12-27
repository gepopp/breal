<?php

namespace App\Mail;

use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CspSummaryMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Anybody can post reports, so the length of the mail is limited.
     */
    public const MAX_VIOLATIONS = 25;

    public int $hidden;

    /**
     * @param  list<array{directive: string, blocked: string, count: int, enforced: int, new: bool, pages: list<string>, page_count: int, source: string}>  $violations
     */
    public function __construct(public array $violations, public CarbonImmutable $firstDay, public CarbonImmutable $lastDay)
    {
        $this->hidden = max(0, count($violations) - self::MAX_VIOLATIONS);
        $this->violations = array_slice($violations, 0, self::MAX_VIOLATIONS);
    }

    public function envelope(): Envelope
    {
        $new = count(array_filter(array_column($this->violations, 'new')));

        return new Envelope(
            subject: 'CSP-Wochenbericht '.$this->firstDay->format('d.m.').' bis '.$this->lastDay->format('d.m.Y').($new > 0 ? " ({$new} neu)" : ''),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.csp-summary-mail',
            with: ['groups' => array_filter([
                'Neu in dieser Woche' => array_filter($this->violations, fn (array $violation): bool => $violation['new']),
                'Bereits bekannt' => array_filter($this->violations, fn (array $violation): bool => ! $violation['new']),
            ])],
        );
    }
}
