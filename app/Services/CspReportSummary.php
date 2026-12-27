<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Generator;
use Illuminate\Support\Str;

/**
 * Groups the violations in the "csp" log (written by App\Http\Controllers\CspReportController) by directive and
 * blocked host, for the weekly mail.
 *
 * The log contains what browsers, or anybody else, posted to the public report address: treat every value as
 * untrusted text.
 */
class CspReportSummary
{
    private const MAX_PAGES = 3;

    /**
     * The violations from $from up to and including $to (whole days). "New" is a violation that none of the older
     * log files contains; they go back as far as the log channel keeps them.
     *
     * @return list<array{directive: string, blocked: string, count: int, enforced: int, new: bool, pages: list<string>, page_count: int, source: string}>
     */
    public function between(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $first = $from->toDateString();
        $last = $to->toDateString();
        $groups = [];
        $known = [];

        foreach ($this->reports() as $date => $report) {
            if ($date > $last) {
                continue;
            }

            $blocked = $this->blocked($report['blocked']);
            $key = $report['directive'].' '.$blocked;

            if ($date < $first) {
                $known[$key] = true;

                continue;
            }

            $groups[$key] ??= ['directive' => $report['directive'], 'blocked' => $blocked, 'count' => 0, 'enforced' => 0, 'pages' => [], 'sources' => []];
            $groups[$key]['count']++;
            $groups[$key]['enforced'] += $report['disposition'] === 'enforce' ? 1 : 0;

            $page = parse_url($report['document'], PHP_URL_PATH) ?: '/';
            $groups[$key]['pages'][$page] = ($groups[$key]['pages'][$page] ?? 0) + 1;

            if ($source = $this->withoutQuery($report['source'])) {
                $groups[$key]['sources'][$source] = ($groups[$key]['sources'][$source] ?? 0) + 1;
            }
        }

        return collect($groups)
            ->map(function (array $group, string $key) use ($known): array {
                arsort($group['pages']);
                arsort($group['sources']);

                return [
                    'directive' => $group['directive'],
                    'blocked' => $group['blocked'],
                    'count' => $group['count'],
                    'enforced' => $group['enforced'],
                    'new' => ! isset($known[$key]),
                    'pages' => array_map(strval(...), array_slice(array_keys($group['pages']), 0, self::MAX_PAGES)),
                    'page_count' => count($group['pages']),
                    'source' => (string) array_key_first($group['sources']),
                ];
            })
            ->sortBy([['new', 'desc'], ['count', 'desc']])
            ->values()
            ->all();
    }

    /**
     * Every report in the log files, with the date of its file as key.
     *
     * @return Generator<string, array{directive: string, blocked: string, document: string, source: string, disposition: string}>
     */
    private function reports(): Generator
    {
        $files = glob(Str::beforeLast((string) config('logging.channels.csp.path'), '.log').'-????-??-??.log') ?: [];

        foreach ($files as $file) {
            $date = substr(basename($file, '.log'), -10);
            $handle = fopen($file, 'r');

            if ($handle === false) {
                continue;
            }

            while (($line = fgets($handle)) !== false) {
                $report = json_decode(Str::match('/\{.*\}/', $line), true);

                if (! is_array($report) || ! is_string($report['directive'] ?? null)) {
                    continue;
                }

                $text = fn (string $field): string => is_string($report[$field] ?? null) ? Str::squish($report[$field]) : '';

                yield $date => [
                    'directive' => $text('directive'),
                    'blocked' => $text('blocked'),
                    'document' => $text('document'),
                    'source' => $text('source'),
                    'disposition' => $text('disposition'),
                ];
            }

            fclose($handle);
        }
    }

    /**
     * The host of a blocked address, or the keyword the browser sends instead ("inline", "eval", "blob", "data").
     */
    private function blocked(string $blocked): string
    {
        return parse_url($blocked, PHP_URL_HOST) ?: Str::before($blocked, ':');
    }

    /**
     * Host and path of an address; the query can contain identifiers of the visitor.
     */
    private function withoutQuery(string $url): string
    {
        $host = parse_url($url, PHP_URL_HOST);

        return $host ? $host.parse_url($url, PHP_URL_PATH) : '';
    }
}
