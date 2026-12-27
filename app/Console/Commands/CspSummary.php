<?php

namespace App\Console\Commands;

use App\Mail\CspSummaryMail;
use App\Services\CspReportSummary;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CspSummary extends Command
{
    protected $signature = 'csp:summary {--dry-run : only list the violations}';

    protected $description = 'Mails a summary of the Content Security Policy violations of the last seven days (without today)';

    public function handle(CspReportSummary $summary): int
    {
        $to = CarbonImmutable::yesterday();
        $from = $to->subDays(6);
        $violations = $summary->between($from, $to);

        if ($violations === []) {
            $this->info('No violations, nothing sent.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->table(['New', 'Directive', 'Blocked', 'Entries', 'Pages'], array_map(fn (array $violation): array => [
                $violation['new'] ? 'yes' : '', $violation['directive'], $violation['blocked'], $violation['count'], $violation['page_count'],
            ], $violations));
            $this->info(count($violations).' violations (nothing sent).');

            return self::SUCCESS;
        }

        $recipient = config('security.csp.summary_recipient');

        if (blank($recipient)) {
            $this->error('No recipient for the summary (SECURITY_CSP_SUMMARY_RECIPIENT).');

            return self::FAILURE;
        }

        Mail::to($recipient)->queue(new CspSummaryMail($violations, $from, $to));
        $this->info(count($violations).' violations sent.');

        return self::SUCCESS;
    }
}
