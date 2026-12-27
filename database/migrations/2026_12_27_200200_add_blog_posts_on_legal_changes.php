<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Three more blog entries on recent legal changes, with a placeholder text like the first 18.
 */
return new class extends Migration
{
    private const BODY = '<p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum.</p>'
        .'<h2>Lorem ipsum dolor sit amet</h2>'
        .'<p>Stet clita kasd gubergren, no sea takimata sanctus est lorem ipsum dolor sit amet. Consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua.</p>'
        .'<h2>Consetetur sadipscing elitr</h2>'
        .'<p>At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat.</p>';

    /**
     * Slug => [German title, English title, tag, related links].
     *
     * @var array<string, array{0: string, 1: string, 2: string, 3: list<string>}>
     */
    private const POSTS = [
        'immobilienertragsteuer-ab-2027' => [
            'Immobilie verkaufen ab 2027: Was sich bei der Immobilienertragsteuer ändert',
            'Selling property from 2027: what changes in real estate income tax',
            'makler',
            ['page:makler.home', 'blog:wohnung-verkaufen-in-wien', 'blog:was-ist-meine-immobilie-wert'],
        ],
        'airbnb-im-haus' => [
            'Airbnb im Haus: Was Eigentümer:innen in Wien ab 2027 wissen müssen',
            'Airbnb in the building: what owners in Vienna need to know from 2027',
            'verwaltung',
            ['faq:kurzzeitvermietung-in-der-eu-was-die-neuen-regeln-fur-sie-jetzt-bedeuten', 'leistung:wohnungseigentum', 'blog:befristet-vermieten'],
        ],
        'befristet-vermieten' => [
            'Befristet vermieten: Wann fünf Jahre Pflicht sind und wann drei reichen',
            'Fixed-term letting: when five years are mandatory and when three are enough',
            'verwaltung',
            ['faq:wie-ist-der-aktuelle-stand-bei-der-diskussion-um-wertsicherungsklauseln-in-mietvertragen', 'leistung:verwaltung-einzelner-wohnungen-oder-wohnungseigentumspakete', 'blog:richtwert-kategorie-oder-freier-mietzins'],
        ],
    ];

    public function up(): void
    {
        $now = now();
        $json = fn (array $value): string => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        foreach (self::POSTS as $slug => [$german, $english, $tag, $related]) {
            DB::table('blog_posts')->insertOrIgnore([
                'slug' => $slug,
                'title' => $json(['de' => $german, 'en' => $english]),
                'body' => $json(['de' => self::BODY, 'en' => self::BODY]),
                'tags' => $json([$tag]),
                'related' => $json($related),
                'published_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('blog_posts')->whereIn('slug', array_keys(self::POSTS))->delete();
    }
};
