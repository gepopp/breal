<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The 18 proposed blog entries with title, tag and related links; the text is a placeholder. An entry with
 * "Lorem ipsum" in its text is kept from search engines (App\Models\BlogPost::isPlaceholder).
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
        'hausverwaltung-wechseln-in-wien' => [
            'Hausverwaltung wechseln in Wien: Ablauf, Fristen und nötige Beschlüsse',
            'Changing your property manager in Vienna: process, deadlines and required resolutions',
            'verwaltung',
            ['service:hausverwaltung-wechseln', 'faq:wie-finde-ich-die-passende-hausverwaltung-fur-meine-immobilie', 'blog:eigentuemerversammlung-gueltige-beschluesse'],
        ],
        'betriebskostenabrechnung-verstehen' => [
            'Betriebskostenabrechnung verstehen: Was darf verrechnet werden und was nicht?',
            'Understanding the operating costs statement: what may be charged and what may not?',
            'verwaltung',
            ['faq:was-gehort-zu-den-betriebskosten', 'faq:wann-erhalte-ich-meine-betriebskostenabrechnung', 'blog:richtwert-kategorie-oder-freier-mietzins'],
        ],
        'ruecklage-im-wohnungseigentum' => [
            'Rücklage im Wohnungseigentum: Wie viel ist genug?',
            'Reserve fund in condominium ownership: how much is enough?',
            'verwaltung',
            ['leistung:wohnungseigentum', 'blog:eigentuemerversammlung-gueltige-beschluesse', 'blog:altbau-sanieren-in-wien'],
        ],
        'eigentuemerversammlung-gueltige-beschluesse' => [
            'Eigentümerversammlung: So kommen gültige Beschlüsse zustande',
            'Owners’ meeting: how valid resolutions are passed',
            'verwaltung',
            ['leistung:wohnungseigentum', 'blog:ruecklage-im-wohnungseigentum', 'blog:hausverwaltung-wechseln-in-wien'],
        ],
        'zinshaus-geerbt' => [
            'Zinshaus geerbt: Die ersten zehn Schritte für neue Eigentümer:innen',
            'Inherited an apartment building: the first ten steps for new owners',
            'verwaltung',
            ['leistung:hauseigentum-zinshaus', 'blog:was-ist-meine-immobilie-wert', 'blog:richtwert-kategorie-oder-freier-mietzins'],
        ],
        'schaden-in-der-wohnung-wer-zahlt' => [
            'Schaden in der Wohnung: Wer zahlt – Mieter:in, Vermieter:in oder Versicherung?',
            'Damage in the flat: who pays – tenant, landlord or insurance?',
            'verwaltung',
            ['faq:wer-ist-mein-ansprechpartner-bei-schaden-oder-reparaturen', 'faq:was-zahlt-als-notfall', 'service:schadensformular'],
        ],
        'richtwert-kategorie-oder-freier-mietzins' => [
            'Richtwert, Kategorie oder freier Mietzins: Was gilt für meine Wohnung?',
            'Guideline, category or freely agreed rent: which applies to my flat?',
            'verwaltung',
            ['faq:wie-ist-der-aktuelle-stand-bei-der-diskussion-um-wertsicherungsklauseln-in-mietvertragen', 'leistung:hauseigentum-zinshaus', 'blog:betriebskostenabrechnung-verstehen'],
        ],
        'wohnung-verkaufen-in-wien' => [
            'Wohnung verkaufen in Wien: Der Ablauf von der Bewertung bis zum Grundbuch',
            'Selling a flat in Vienna: from valuation to the land register',
            'makler',
            ['page:makler.home', 'blog:was-ist-meine-immobilie-wert', 'blog:unterlagen-fuer-den-wohnungsverkauf'],
        ],
        'was-ist-meine-immobilie-wert' => [
            'Was ist meine Immobilie wert? Diese Faktoren bestimmen den Preis',
            'What is my property worth? The factors that determine the price',
            'makler',
            ['page:makler.kontakt', 'blog:wohnung-verkaufen-in-wien', 'blog:zinshaus-geerbt'],
        ],
        'nebenkosten-beim-wohnungskauf' => [
            'Nebenkosten beim Wohnungskauf: Womit Käufer:innen rechnen müssen',
            'Additional costs when buying a flat: what buyers should expect',
            'makler',
            ['page:makler.home', 'blog:bestellerprinzip-maklerprovision', 'blog:ruecklage-im-wohnungseigentum'],
        ],
        'bestellerprinzip-maklerprovision' => [
            'Bestellerprinzip: Wer zahlt die Maklerprovision bei der Miete?',
            'The “Bestellerprinzip”: who pays the agent’s commission on rentals?',
            'makler',
            ['page:makler.kontakt', 'blog:geschaeftslokal-mieten-in-wien', 'blog:nebenkosten-beim-wohnungskauf'],
        ],
        'unterlagen-fuer-den-wohnungsverkauf' => [
            'Diese Unterlagen brauchen Sie für den Verkauf Ihrer Wohnung',
            'The documents you need to sell your flat',
            'makler',
            ['leistung:energieausweis', 'blog:wohnung-verkaufen-in-wien', 'blog:energieausweis-pflicht-und-aussage'],
        ],
        'geschaeftslokal-mieten-in-wien' => [
            'Geschäftslokal mieten in Wien: Worauf Sie vor der Unterschrift achten sollten',
            'Renting business premises in Vienna: what to check before signing',
            'makler',
            ['leistung:gewerbeimmobilienverwaltung', 'page:makler.home', 'blog:bestellerprinzip-maklerprovision'],
        ],
        'altbau-sanieren-in-wien' => [
            'Altbau sanieren in Wien: Was Eigentümer:innen vor dem Start klären sollten',
            'Renovating a period building in Vienna: what owners should clarify before starting',
            'technik',
            ['leistung:sanierungskonzepte', 'leistung:fordermanagement', 'faq:ich-mochte-eine-bauliche-veranderung-vornehmen-was-ist-erlaubt'],
        ],
        'energieausweis-pflicht-und-aussage' => [
            'Energieausweis: Wann er Pflicht ist und was er aussagt',
            'Energy performance certificate: when it is required and what it tells you',
            'technik',
            ['leistung:energieausweis', 'faq:welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung', 'blog:raus-aus-gas'],
        ],
        'sicherheitspruefung-nach-oenorm' => [
            'Sicherheitsprüfung nach ÖNORM: Was bei Wohnhäusern regelmäßig kontrolliert wird',
            'Safety inspection under ÖNORM: what is checked regularly in residential buildings',
            'technik',
            ['leistung:onorm-b-1300-b-1301', 'leistung:objektbegehungen', 'leistung:bauwerksbuch'],
        ],
        'raus-aus-gas' => [
            'Raus aus Gas: Welche Heizalternativen gibt es im Wiener Altbau?',
            'Moving away from gas: which heating alternatives are there in Vienna’s period buildings?',
            'technik',
            ['leistung:fordermanagement', 'leistung:sanierungskonzepte', 'blog:energieausweis-pflicht-und-aussage'],
        ],
        'vom-sanierungsfall-zur-neuvermietung' => [
            'Vom Sanierungsfall zur Neuvermietung: Ein Wiener Zinshaus im Porträt',
            'From renovation case to new letting: portrait of a Viennese apartment building',
            'gruppe',
            ['leistung:hauseigentum-zinshaus', 'leistung:sanierungskonzepte', 'page:makler.home'],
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
