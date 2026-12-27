<?php

/*
 * Proposed texts (2026-12-27), shown while the switch at the bottom of the screen is on "Neuer Text"; see App\Services\TextDrafts.
 * <mark>[…]</mark> is a fact the client still has to supply or confirm.
 */
return [

    'switch' => [
        'label' => 'Textfassung',
        'bisher' => 'Alter Text',
        'neu' => 'Neuer Text',
    ],

    'meta' => [
        'hausverwaltung' => [
            'start' => [
                'title' => 'Hausverwaltung in Wien – be real Verwaltung',
                'description' => 'be real Verwaltung betreut Zinshäuser, Wohnungseigentum und Gewerbeimmobilien in Wien. Mit fester Ansprechperson, klarer Abrechnung und einfachem Wechsel.',
            ],
        ],
        'makler' => ['start' => ['title' => 'Immobilienmakler in Wien – be real Makler']],
        'technik' => ['start' => ['title' => 'Baumanagement und Sanierung in Wien – be real Technik']],
    ],

    'gruppe' => [
        'lead' => 'Hausverwaltung, Makler und Technik in Wien – unter einem Dach',
    ],

    // By settings group and property; App\Settings\BaseSettings returns these instead of the text from the admin panel.
    'settings' => [
        'translatable_hausverwaltung_landingpage' => [
            'about_text' => '<p>Hinter be real stehen Tanja Bachschwöller-Eybel und Lukas Eybel. „be“ sind ihre Initialen, „real“ kommt von „Realitäten“. Der Name steht auch für unsere Art zu arbeiten: nah am Kunden und ohne Umwege.</p><p>Als Familienbetrieb wissen wir: Wo viele Menschen unter einem Dach leben oder arbeiten, treffen unterschiedliche Bedürfnisse und Erwartungen aufeinander. Deshalb hören wir zuerst zu und schlagen dann eine Lösung vor.</p><p>Das gilt in allen drei Bereichen: in der Eigentümerversammlung genauso wie beim Verkauf einer Wohnung oder bei der Planung einer Sanierung.</p>',
            'timeline_intro' => '<p>Unsere Wurzeln liegen in der Hausverwaltung. 2006 übernahm Christian Bontus eine Wiener Hausverwaltung, die schon seit Jahrzehnten bestand. 2015 kam die Dr. Gerhard Stingl Hausverwaltung dazu, 2021 mit be real Makler die Immobilienvermittlung und <mark>[Jahr]</mark> mit be real Technik das Baumanagement.</p><p>Seit 2023 heißt die Hausverwaltung be real. Anfang 2025 haben Tanja Bachschwöller-Eybel und Lukas Eybel die restlichen Anteile übernommen und führen sie seither als alleinige Eigentümer.</p>',
            'hero_subheader' => 'Hausverwaltung in Wien',
            'hero_introtext' => '<p>Wir verwalten Zinshäuser, Wohnungseigentum und Gewerbeimmobilien in Wien. Sie haben eine feste Ansprechperson, die Ihr Haus kennt, und eine Abrechnung, die Sie nachvollziehen können. <mark>[Derzeit betreuen wir … Häuser mit … Einheiten.]</mark></p>',
            'competence_introtext' => '<p>Von der Betriebskostenabrechnung bis zur Eigentümerversammlung: Wählen Sie, was zu Ihrer Immobilie passt.</p>',
            'text' => '<ul><li><strong>Feste Ansprechperson:</strong> Ein Team betreut Ihr Haus dauerhaft. <mark>[Rückmeldung innerhalb von …]</mark></li><li><strong>Regelmäßig vor Ort:</strong> Wir prüfen den Zustand Ihrer Liegenschaft vierteljährlich und bei Bedarf sofort.</li><li><strong>Kosten im Blick:</strong> Wir überprüfen Versicherungs-, Wartungs- und Serviceverträge und holen Angebote ein.</li><li><strong>Technik und Makler im Haus:</strong> Für Sanierungen und Neuvermietungen sitzen die Kolleg:innen im selben Büro.</li></ul>',
            'reference_introtext' => '<p>Vom Gründerzeithaus in der Rotenturmstraße bis zur Gewerbeimmobilie in der Triester Straße: eine Auswahl der Häuser, die wir verwalten.</p>',
        ],
        'translatable_makler' => [
            'intro_subtitle' => 'Immobilienmakler in Wien',
            'intro_description' => '<p>Wir vermitteln Wohnungen, Geschäftslokale, Büros und Zinshäuser in Wien, zur Miete und zum Kauf. Weil unsere Hausverwaltung im selben Büro sitzt, kennen wir auch die Seite der Eigentümer:innen.</p>',
            'about_heading' => 'Tanja Bachschwöller-Eybel, BA',
            'about_text' => '<p>Tanja Bachschwöller-Eybel hat be real Makler 2021 gemeinsam mit Lukas Eybel gegründet und ist Geschäftsführerin und Eigentümerin. Sie hat Real Estate Management studiert und arbeitet mit einem Netzwerk von Kooperationspartnern.</p>',
            'cta_subheader' => 'Wir vermitteln auch Ihre Immobilie',
            'cta_text' => '<p>Sie möchten verkaufen oder vermieten? Wir bewerten Ihre Immobilie, planen die Vermarktung und begleiten Sie bis zum Abschluss. <mark>[Kosten der Erstbewertung, Ablauf]</mark></p>',
        ],
        'translatable_technik' => [
            'hero_subheader' => 'Baumanagement und Sanierung in Wien',
            'hero_introtext' => '<p>Wir prüfen, planen und begleiten Bauvorhaben an bestehenden Gebäuden: vom Energieausweis über die Sicherheitsprüfung nach ÖNORM bis zur Sanierung. Für Eigentümer:innen und für Hausverwaltungen.</p>',
            'about_text' => '<p>Eine Sanierung gelingt, wenn Technik und Verwaltung zusammenarbeiten. Bei uns tun sie das täglich. Deshalb planen wir so, dass Kosten, Bewohner:innen und Bauablauf von Anfang an berücksichtigt sind.</p>',
        ],
    ],

    'verwaltung' => [
        'work' => ['tag' => 'trusted', 'heading' => 'So arbeiten wir'],
        'change' => [
            'tag' => 'at ease',
            'heading' => 'Hausverwaltung wechseln',
            'intro' => 'Ein Wechsel ist einfacher, als viele denken. <mark>[Wir begleiten Sie dabei:]</mark>',
            'steps' => [
                ['title' => 'Kennenlernen', 'text' => 'Sie erzählen uns von Ihrem Haus, wir machen ein Angebot.'],
                ['title' => 'Kündigung', 'text' => 'Wir besprechen mit Ihnen Fristen und nötige Beschlüsse.'],
                ['title' => 'Übernahme', 'text' => 'Wir übernehmen Unterlagen, Konten und Verträge von der bisherigen Verwaltung.'],
                ['title' => 'Start', 'text' => 'Wir informieren die Bewohner:innen und prüfen die letzte Abrechnung auf Einsparungen.'],
            ],
        ],
        'contact' => '<p>Sie suchen eine Hausverwaltung oder möchten wechseln? Schreiben Sie uns kurz, worum es geht. Wir melden uns <mark>[innerhalb von …]</mark>.</p>',
    ],

    // By slug. "body_intro" replaces the first paragraph of the text, the list of services below it stays.
    'competence' => [
        'hauseigentum-zinshaus' => [
            'name' => 'Zinshausverwaltung in Wien',
            'description' => 'Ein Zinshaus zu besitzen heißt, sich mit Mietrecht, Abrechnung und Instandhaltung zu beschäftigen. Das nehmen wir Ihnen ab: Wir erstellen Mietverträge, schreiben die Mieten vor, kümmern uns um offene Zahlungen und rechnen Betriebskosten und Erträge jährlich ab.',
            'body_intro' => '<p>Das Mietrechtsgesetz zählt zu den kompliziertesten Rechtsbereichen des Landes. Wir behalten Änderungen im Blick und sagen Ihnen, was sie für Ihr Haus bedeuten.</p>',
        ],
    ],

];
