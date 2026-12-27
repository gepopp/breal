<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The service and Leistungen pages moved below /verwaltung. Links to them in the FAQ answers and in the page texts
 * get the new address, so visitors and search engines do not take the detour over the redirect. Absolute links to
 * the own website become relative, and the old placeholder tab in one FAQ answer becomes the tab it was renamed to.
 */
return new class extends Migration
{
    private const LINK = '#href="(?:https?://(?:www\.)?bereal-immobilien\.at)?(/en)?/(service|leistungen|leistung)(?=["/?\#])#';

    public function up(): void
    {
        $this->updateColumn('questions', 'answer');
        $this->updateColumn('settings', 'payload');
    }

    public function down(): void
    {
        // Link correction, the old addresses redirect to the new ones.
    }

    private function updateColumn(string $table, string $column): void
    {
        DB::table($table)
            ->where($column, 'like', '%service%')
            ->orWhere($column, 'like', '%leistung%')
            ->get(['id', $column])
            ->each(function (object $row) use ($table, $column): void {
                $old = json_decode((string) $row->{$column}, true);
                $new = $this->withNewLinks($old);

                if ($new !== $old) {
                    DB::table($table)->where('id', $row->id)->update([
                        $column => json_encode($new, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    ]);
                }
            });
    }

    private function withNewLinks(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map($this->withNewLinks(...), $value);
        }

        if (! is_string($value)) {
            return $value;
        }

        return str_replace(
            '/verwaltung/service?tab=aliquam-repudiandae-expedita-rerum',
            '/verwaltung/service?tab=sepa-mandat',
            preg_replace(self::LINK, 'href="$1/verwaltung/$2', $value),
        );
    }
};
