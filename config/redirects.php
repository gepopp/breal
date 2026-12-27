<?php

/*
|--------------------------------------------------------------------------
| Permanent redirects for old addresses
|--------------------------------------------------------------------------
|
| "old path" or "old path?query" => "new path" or "new path?query". Both are
| answered with 301 by App\Http\Middleware\RedirectLegacyUrls; a language
| prefix ("/en") is kept. Add the addresses of the old website and anything
| that shows up as "not found" in Search Console here.
|
*/

return [

    // Pages that only got a new address. The query is kept, because it selects the service (?tab=...) and carries
    // campaign parameters. The service pages (/leistung/...) are redirected by their route, see routes/web.php.
    'moved' => [
        '/leistungen' => '/verwaltung/leistungen',
        '/service' => '/verwaltung/service',
    ],

    'permanent' => [

        // The page of the group became the start page.
        '/gruppe' => '/',

        // The company story ("Why be real?", "Our Story") is on the start page.
        '/ueber-uns' => '/',

        // The section start pages lost their "/start" suffix.
        '/makler/start' => '/makler',
        '/technik/start' => '/technik',

        // The page about the Makler company was removed; its text is on the start page of the section.
        '/makler/ueber-uns' => '/makler',

        // Team and Karriere exist once for the whole group.
        '/makler/karriere' => '/karriere',
        '/makler/team' => '/team',
        '/technik/karriere' => '/karriere',
        '/technik/team' => '/team',

        // Old Bontus Eybel website (bontus-eybel.at): the resident service page, indexed by Google, is now the service page.
        '/bewohnerservice' => '/verwaltung/service',

        // Addresses of the website before the relaunch that Bing still lists (Webmaster Tools, 2026-11-12).
        '/immobilien' => '/makler/immobiliensuche',
        '/immobilien/start' => '/makler',
        '/miete' => '/makler/immobiliensuche',
        '/verwalterservice' => '/unternehmensservice',
        '/ueber_uns' => '/',
        '/ueber_uns/team' => '/team',
        '/eigentum' => '/makler/immobiliensuche',

        // Never a page, but Google still shows it (372 impressions, Search Console 2026-12-04); decided by Markus.
        '/app' => '/verwaltung/service',

        // Damage report of the old website; the form is a service now (Google Search Console, 2026-11-15).
        '/schadensmeldung' => '/verwaltung/service?tab=schadensformular',

        // Placeholder slugs from the seed data; renamed by a migration. Google still knows the address under every section.
        '/leistung/alias-qui-vel-ea-repellendus' => '/verwaltung/leistung/bauverwaltung',
        '/makler/leistung/alias-qui-vel-ea-repellendus' => '/verwaltung/leistung/bauverwaltung',
        '/technik/leistung/alias-qui-vel-ea-repellendus' => '/verwaltung/leistung/bauverwaltung',
        '/service?tab=aliquam-repudiandae-expedita-rerum' => '/verwaltung/service?tab=sepa-mandat',

    ],

];
