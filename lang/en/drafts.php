<?php

/*
 * Proposed texts, translated from lang/de/drafts.php; see App\Services\TextDrafts.
 * <mark>[…]</mark> is a fact the client still has to supply or confirm.
 */
return [

    'switch' => [
        'label' => 'Text version',
        'bisher' => 'Old text',
        'neu' => 'New text',
    ],

    'meta' => [
        'hausverwaltung' => [
            'start' => [
                'title' => 'Property Management in Vienna – be real Verwaltung',
                'description' => 'be real Verwaltung manages apartment buildings, condominiums and commercial properties in Vienna. One contact person, clear statements, an easy switch.',
            ],
        ],
        'makler' => ['start' => ['title' => 'Real Estate Agent in Vienna – be real Makler']],
        'technik' => ['start' => ['title' => 'Construction Management in Vienna – be real Technik']],
    ],

    'gruppe' => [
        'lead' => 'Property management, estate agents and engineering in Vienna – under one roof',
    ],

    'settings' => [
        'translatable_hausverwaltung_landingpage' => [
            'about_text' => '<p>Behind be real are Tanja Bachschwöller-Eybel and Lukas Eybel. “be” stands for their initials, “real” comes from “Realitäten”, an Austrian word for real estate. The name also describes how we work: close to our clients and without detours.</p><p>As a family business we know: where many people live or work under one roof, different needs and expectations meet. That is why we listen first and then suggest a solution.</p><p>This applies to all three areas: at an owners’ meeting just as much as when selling an apartment or planning a renovation.</p>',
            'timeline_intro' => '<p>Our roots are in property management. In 2006, Christian Bontus took over a Viennese property management company that had already existed for decades. Dr. Gerhard Stingl Hausverwaltung joined in 2015, estate agency services followed in 2021 with be real Makler, and construction management in <mark>[year]</mark> with be real Technik.</p><p>The property management company has been called be real since 2023. At the beginning of 2025, Tanja Bachschwöller-Eybel and Lukas Eybel took over the remaining shares and have run it as sole owners ever since.</p>',
            'hero_subheader' => 'Property management in Vienna',
            'hero_introtext' => '<p>We manage apartment buildings, condominiums and commercial properties in Vienna. You have one contact person who knows your building, and statements you can follow. <mark>[We currently look after … buildings with … units.]</mark></p>',
            'competence_introtext' => '<p>From the statement of operating costs to the owners’ meeting: choose what suits your property.</p>',
            'text' => '<ul><li><strong>One contact person:</strong> The same team looks after your building permanently. <mark>[Reply within …]</mark></li><li><strong>Regularly on site:</strong> We check the condition of your property every quarter, and immediately when needed.</li><li><strong>Costs under control:</strong> We review insurance, maintenance and service contracts and obtain quotes.</li><li><strong>Engineers and agents in-house:</strong> For renovations and new lettings, our colleagues work in the same office.</li></ul>',
            'reference_introtext' => '<p>From the 19th-century building in Rotenturmstraße to the commercial property in Triester Straße: a selection of the buildings we manage.</p>',
        ],
        'translatable_makler' => [
            'intro_subtitle' => 'Real estate agent in Vienna',
            'intro_description' => '<p>We broker apartments, business premises, offices and apartment buildings in Vienna, for rent and for sale. Our property management team works in the same office, so we also know the owner’s side.</p>',
            'about_heading' => 'Tanja Bachschwöller-Eybel, BA',
            'about_text' => '<p>Tanja Bachschwöller-Eybel founded be real Makler together with Lukas Eybel in 2021 and is its managing director and owner. She studied Real Estate Management and works with a network of partners.</p>',
            'cta_subheader' => 'We also sell or let your property',
            'cta_text' => '<p>Would you like to sell or let? We value your property, plan the marketing and support you until the contract is signed. <mark>[Cost of the first valuation, procedure]</mark></p>',
        ],
        'translatable_technik' => [
            'hero_subheader' => 'Construction management and renovation in Vienna',
            'hero_introtext' => '<p>We inspect, plan and supervise construction work on existing buildings: from the energy performance certificate and the safety inspection under ÖNORM standards to the renovation itself. For owners and for property managers.</p>',
            'about_text' => '<p>A renovation succeeds when engineers and property managers work together. Ours do so every day. That is why we plan with costs, residents and the construction schedule in mind from the start.</p>',
        ],
    ],

    'verwaltung' => [
        'work' => ['tag' => 'trusted', 'heading' => 'How we work'],
        'change' => [
            'tag' => 'at ease',
            'heading' => 'Changing your property manager',
            'intro' => 'Changing is easier than many people think. <mark>[We guide you through it:]</mark>',
            'steps' => [
                ['title' => 'Getting to know you', 'text' => 'You tell us about your building, we make you an offer.'],
                ['title' => 'Notice', 'text' => 'We discuss notice periods and any resolutions needed with you.'],
                ['title' => 'Handover', 'text' => 'We take over documents, accounts and contracts from the previous manager.'],
                ['title' => 'Start', 'text' => 'We inform the residents and check the last statement for possible savings.'],
            ],
        ],
        'contact' => '<p>Are you looking for a property manager, or would you like to change? Tell us briefly what it is about. We will reply <mark>[within …]</mark>.</p>',
    ],

    'competence' => [
        'hauseigentum-zinshaus' => [
            'name' => 'Apartment building management in Vienna',
            'description' => 'Owning an apartment building means dealing with tenancy law, statements and maintenance. We take care of that for you: we draw up tenancy agreements, invoice the rents, follow up on outstanding payments and prepare annual statements of operating costs and income.',
            'body_intro' => '<p>The Austrian Tenancy Act is one of the most complicated areas of law in the country. We keep track of changes and tell you what they mean for your building.</p>',
        ],
    ],

];
