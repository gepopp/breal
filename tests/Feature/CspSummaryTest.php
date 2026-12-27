<?php

namespace Tests\Feature;

use App\Mail\CspSummaryMail;
use App\Services\CspReportSummary;
use Carbon\CarbonImmutable;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CspSummaryTest extends TestCase
{
    use RefreshDatabase;

    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->directory = sys_get_temp_dir().'/csp-summary-'.uniqid();
        File::makeDirectory($this->directory);
        config(['logging.channels.csp.path' => $this->directory.'/csp.log', 'security.csp.summary_recipient' => 'technik@example.at']);

        // A Monday: the summary covers 14 to 20 December.
        $this->travelTo('2026-12-21 08:00:00');
        Mail::fake();
    }

    protected function tearDown(): void
    {
        Log::forgetChannel('csp');
        File::deleteDirectory($this->directory);

        parent::tearDown();
    }

    private function report(string $date, array $overrides = []): void
    {
        $report = $overrides + [
            'directive' => 'connect-src',
            'blocked' => 'https://tracker.example.com/collect?gclid=geheim',
            'document' => 'https://www.example.at/team?x=1',
            'source' => 'https://www.example.at/build/app.js?id=geheim',
            'line' => 1,
            'disposition' => 'report',
        ];

        File::append($this->directory."/csp-{$date}.log", "[{$date} 10:00:00] production.INFO: CSP violation ".json_encode($report, JSON_UNESCAPED_SLASHES)." \n");
    }

    private function violations(): array
    {
        return app(CspReportSummary::class)->between(CarbonImmutable::parse('2026-12-14'), CarbonImmutable::parse('2026-12-20'));
    }

    public function test_violations_are_grouped_by_directive_and_host_with_new_ones_first(): void
    {
        $this->report('2026-12-01');
        $this->report('2026-12-14');
        $this->report('2026-12-20', ['blocked' => 'https://tracker.example.com/other', 'document' => 'https://www.example.at/']);
        $this->report('2026-12-16', ['directive' => 'worker-src', 'blocked' => 'blob', 'source' => '', 'disposition' => 'enforce']);

        $this->assertSame([
            ['directive' => 'worker-src', 'blocked' => 'blob', 'count' => 1, 'enforced' => 1, 'new' => true, 'pages' => ['/team'], 'page_count' => 1, 'source' => ''],
            ['directive' => 'connect-src', 'blocked' => 'tracker.example.com', 'count' => 2, 'enforced' => 0, 'new' => false, 'pages' => ['/team', '/'], 'page_count' => 2, 'source' => 'www.example.at/build/app.js'],
        ], $this->violations());
    }

    public function test_only_the_requested_days_count_and_broken_lines_are_skipped(): void
    {
        $this->report('2026-12-13');
        $this->report('2026-12-21');
        File::put($this->directory.'/csp-2026-12-15.log', "kein Bericht\n[2026-12-15] {kaputt}\n{\"directive\":[1]}\n\n");

        $this->assertSame([], $this->violations());
    }

    public function test_the_summary_reads_what_the_report_address_writes(): void
    {
        Log::forgetChannel('csp');

        $this->call('POST', '/csp-report', [], [], [], ['CONTENT_TYPE' => 'application/csp-report'], json_encode(['csp-report' => [
            'document-uri' => 'https://www.example.at/kontakt',
            'effective-directive' => 'img-src',
            'blocked-uri' => 'https://bilder.example.com/x.png',
            'disposition' => 'report',
        ]]))->assertNoContent();

        // Monolog names the file after the real date, not the travelled one.
        $today = CarbonImmutable::createFromTimestamp(time(), config('app.timezone'));
        $violations = app(CspReportSummary::class)->between($today->subDay(), $today->addDay());

        $this->assertCount(1, $violations);
        $this->assertSame('bilder.example.com', $violations[0]['blocked']);
        $this->assertSame(['/kontakt'], $violations[0]['pages']);
    }

    public function test_the_command_queues_the_mail_for_the_recipient(): void
    {
        $this->report('2026-12-14');

        $this->artisan('csp:summary')->assertSuccessful();

        Mail::assertQueued(CspSummaryMail::class, fn (CspSummaryMail $mail): bool => $mail->hasTo('technik@example.at')
            && $mail->hasSubject('CSP-Wochenbericht 14.12. bis 20.12.2026 (1 neu)'));
        Mail::assertQueuedCount(1);
    }

    public function test_nothing_is_sent_without_violations_in_a_dry_run_or_without_a_recipient(): void
    {
        $this->artisan('csp:summary')->assertSuccessful();

        $this->report('2026-12-14');
        $this->artisan('csp:summary --dry-run')->expectsOutputToContain('nothing sent')->assertSuccessful();

        config(['security.csp.summary_recipient' => null]);
        $this->artisan('csp:summary')->assertFailed();

        Mail::assertNothingOutgoing();
    }

    public function test_the_mail_shows_the_violations_without_query_strings(): void
    {
        $this->report('2026-12-01');
        $this->report('2026-12-14');
        $this->report('2026-12-15', ['directive' => 'worker-src', 'blocked' => 'blob', 'disposition' => 'enforce']);

        $mail = new CspSummaryMail($this->violations(), CarbonImmutable::parse('2026-12-14'), CarbonImmutable::parse('2026-12-20'));

        $mail->assertSeeInOrderInHtml(['Neu in dieser Woche', 'blob', 'davon 1 blockiert', 'Bereits bekannt', 'tracker.example.com', 'Seiten: /team']);
        $mail->assertDontSeeInHtml('geheim');
        $mail->assertSeeInText('tracker.example.com');
    }

    public function test_reported_text_cannot_add_links_markup_or_length_to_the_mail(): void
    {
        $this->report('2026-12-14', ['directive' => "x\n\n# Titel [Hier](https://boese.example) <img src=y>", 'blocked' => 'inline']);

        foreach (range(1, CspSummaryMail::MAX_VIOLATIONS + 4) as $number) {
            $this->report('2026-12-15', ['blocked' => "https://host{$number}.example.com/"]);
        }

        $mail = new CspSummaryMail($this->violations(), CarbonImmutable::parse('2026-12-14'), CarbonImmutable::parse('2026-12-20'));

        $mail->assertDontSeeInHtml('href="https://boese.example', false);
        $mail->assertDontSeeInHtml('<img src=y', false);
        $mail->assertSeeInHtml('5 weitere Verstöße');
        $this->assertCount(CspSummaryMail::MAX_VIOLATIONS, $mail->violations);
    }

    public function test_the_summary_runs_on_monday_morning_in_production_only(): void
    {
        $event = collect(app(Schedule::class)->events())->sole(fn (Event $event): bool => str_contains((string) $event->command, 'csp:summary'));

        $this->assertSame('0 8 * * 1', $event->expression);
        $this->assertSame(['production'], $event->environments);
    }
}
