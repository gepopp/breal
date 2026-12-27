<?php

/*
 * Proposed FAQ articles (2026-12-27) by the slug of the question, shown while the switch at the bottom of the screen is on
 * "Neuer Text"; see App\Services\TextDrafts. The excerpt is the short answer on the overview and the search description.
 * <mark>[…]</mark> is a fact the client still has to confirm.
 */
return [

    'wie-richte-ich-eine-einzugsermachtigung-fur-mietzahlungen-ein' => [
        'stand' => null,
        'excerpt' => 'The easiest way is a SEPA direct debit mandate: fill in the form, sign it and send it to us. We then collect the rent every month.',
        'answer' => <<<'HTML'
            <p>With a SEPA direct debit mandate we collect rent and operating costs from your account every month. You do not need a standing order, and you do not have to change anything when the amount changes.</p>
            <h2>How to set it up</h2>
            <ul><li>Download the <a href="/en/verwaltung/service?tab=sepa-mandat">SEPA mandate form</a>.</li><li>Enter your name, the address of the apartment and your IBAN.</li><li>Sign the form. The account holder has to sign.</li><li>Send it by post or as a scan to <a href="mailto:office@bereal-immobilien.at">office@bereal-immobilien.at</a>.</li></ul>
            <p>Keep transferring the rent yourself until you see the first direct debit on your account. This way you do not fall into arrears during the changeover.</p>
            <h2>Can I cancel the mandate?</h2>
            <p>Yes, at any time. You can also ask your bank to return a single debit within eight weeks. The rent itself is still due, so if an amount looks wrong, please contact us first.</p>
            <h2>New account?</h2>
            <p>Then we need a new mandate. See <a href="/en/faq/wie-kann-ich-meine-neue-bankverbindung-bekannt-geben">How to give us your new bank details</a>. What you pay each month on top of the rent is explained under <a href="/en/faq/was-gehort-zu-den-betriebskosten">What do operating costs include?</a></p>
            HTML,
    ],

    'was-zahlt-als-notfall' => [
        'stand' => null,
        'excerpt' => 'An emergency is anything that endangers people or causes serious damage to the building: a smell of gas, fire, a burst pipe or falling building parts.',
        'answer' => <<<'HTML'
            <p>It is an emergency if people are in danger or if the building will suffer major damage unless someone acts at once. If there is danger, always call the emergency services first and us afterwards.</p>
            <h2>These cases cannot wait</h2>
            <ul><li>a smell of gas, or fire</li><li>a burst pipe, or water that cannot be turned off</li><li>a power cut in the whole building</li><li>heating failure in winter</li><li>loose or falling building parts, for example after a storm</li><li>people trapped in the lift</li></ul>
            <h2>Important numbers</h2>
            <ul><li><strong>122</strong> fire service</li><li><strong>133</strong> police</li><li><strong>144</strong> ambulance</li><li><strong>112</strong> European emergency number</li><li><strong>128</strong> gas emergency line</li><li><strong>0800 500 600</strong> power faults in the Wiener Netze grid</li></ul>
            <p>The emergency contact for your building is on the information board in the building. More numbers are listed with the <a href="/en/verwaltung/service?tab=schadensformular">damage form</a>.</p>
            <h2>What you can do right away</h2>
            <ul><li><strong>Smell of gas:</strong> open the windows, do not touch light switches or doorbells, no open flames, leave the building and make the call from outside.</li><li><strong>Water leak:</strong> close the main valve of the apartment, do not touch electrical devices in the wet area and warn the neighbours below.</li><li><strong>Power cut:</strong> check whether only your apartment is affected. In that case, look at your fuse box first.</li></ul>
            <h2>What is not an emergency</h2>
            <p>A dripping tap, a broken light in the stairwell or a sticking door is annoying but can wait until the next working day. How to report this kind of damage is explained under <a href="/en/faq/wer-ist-mein-ansprechpartner-bei-schaden-oder-reparaturen">Contact for damage and repairs</a>.</p>
            HTML,
    ],

    'an-wen-kann-ich-mich-bei-weiteren-fragen-wenden' => [
        'stand' => null,
        'excerpt' => 'Call us on +43 1 535 36 19 or write to office@bereal-immobilien.at. Office hours: Monday to Thursday 8 am to 4 pm, Friday 8 am to 12 noon.',
        'answer' => <<<'HTML'
            <p>You can reach our office on <a href="tel:+4315353619">+43 1 535 36 19</a> or by e-mail at <a href="mailto:office@bereal-immobilien.at">office@bereal-immobilien.at</a>.</p>
            <h2>Office hours</h2>
            <ul><li>Monday to Thursday: 8:00 am to 4:00 pm</li><li>Friday: 8:00 am to 12:00 noon</li></ul>
            <p>Our address is Franz-Josefs-Kai 65, 1010 Vienna.</p>
            <h2>The quickest way for your request</h2>
            <ul><li><strong>Damage in the building or apartment:</strong> use the <a href="/en/verwaltung/service?tab=schadensformular">damage form</a>, ideally with photos</li><li><strong>Danger or major damage:</strong> see <a href="/en/faq/was-zahlt-als-notfall">What counts as an emergency?</a></li><li><strong>New bank account:</strong> see <a href="/en/faq/wie-kann-ich-meine-neue-bankverbindung-bekannt-geben">How to give us your new bank details</a></li><li><strong>Ending your tenancy:</strong> in writing with a signature, see <a href="/en/faq/wie-kann-ich-meine-wohnung-kundigen">How to terminate your tenancy</a></li><li><strong>Anything else:</strong> use our <a href="/en/kontakt">contact form</a></li></ul>
            <h2>Details that help us</h2>
            <p>Please always give your name, the address of the building and your door number. If you write to us, add a phone number in case we have questions. You can see who is responsible for what on our <a href="/en/team">team page</a>.</p>
            HTML,
    ],

    'ich-mochte-eine-bauliche-veranderung-vornehmen-was-ist-erlaubt' => [
        'stand' => null,
        'excerpt' => 'Small cosmetic changes are usually fine. Tell us about larger alterations in writing first. In condominiums, the co-owners have a say too.',
        'answer' => <<<'HTML'
            <p>You can usually paint walls, hang pictures and put up furniture without asking. Please check with us first about anything that affects the structure, the pipes and cables or the appearance of the building.</p>
            <h2>What you need to ask about first</h2>
            <ul><li>removing, moving or breaking through walls</li><li>moving a bathroom or kitchen, or changing water, gas or power lines</li><li>laying or removing permanent flooring</li><li>replacing windows, the apartment door or the heating</li><li>fixing an air conditioner, awning or satellite dish to the façade</li></ul>
            <h2>Rules for rented apartments</h2>
            <p>If the Austrian Tenancy Act (MRG) applies to your apartment in full, you have to give notice of major alterations. If the landlord does not object within two months, consent is deemed given (section 9 MRG). For some work, such as sanitary installations or energy saving, the landlord can only refuse in limited cases. In other cases, you may be asked to restore the original condition when you move out. For all other apartments, the rental agreement is what mainly counts.</p>
            <h2>Rules for owner-occupied apartments</h2>
            <p>If the work could affect the interests of others, you need the consent of all co-owners (section 16 WEG, the Condominium Act). Some projects are easier, for example burglar-proof doors, shading, slow charging of electric cars or small balcony solar panels: if you notify the others properly and nobody objects within two months, consent is deemed given.</p>
            <h2>How to ask us</h2>
            <p>Send us an informal letter with a description, a sketch or plan and the planned dates. Please also name the company that will do the work. Some alterations need a permit from the building authority as well. Only start once you have every approval.</p>
            <p>Quiet hours apply to drilling and chiselling, see <a href="/en/faq/wie-funktioniert-die-hausordnung">House rules</a>. For larger projects, <a href="/en/technik">be real Technik</a> can help.</p>
            HTML,
    ],

    'wann-erhalte-ich-meine-betriebskostenabrechnung' => [
        'stand' => null,
        'excerpt' => 'Usually between May and July for the previous year. If the Tenancy Act applies in full, the statement must be available by 30 June.',
        'answer' => <<<'HTML'
            <p>You usually receive the statement for the previous year between May and July, by post or digitally on request. If the Austrian Tenancy Act (MRG) applies to your apartment in full, it must be available by 30 June (section 21 MRG).</p>
            <h2>Why is there a statement?</h2>
            <p>During the year you pay the same amount on account every month, based on the costs of the previous year. Once a year we compare this with the actual costs. The result is a credit or a back payment.</p>
            <h2>When is the amount due?</h2>
            <p>If the MRG applies in full, on the second rent due date after the statement. For a statement issued on 30 June, that is 5 August.</p>
            <h2>I moved in or out during the year</h2>
            <p>If the MRG applies in full, what counts is who is the tenant on the due date. That person pays the back payment or receives the credit, even if they did not live there all year. For other tenancies, the rental agreement applies.</p>
            <h2>Can I see the receipts?</h2>
            <p>Yes. Where the MRG applies in full, main tenants may inspect the receipts and ask for copies at their own expense. Please make an appointment with us. In Vienna, the arbitration board (MA 50) handles disputes about the statement.</p>
            <p>Which items may appear in the statement is explained under <a href="/en/faq/was-gehort-zu-den-betriebskosten">What do operating costs include?</a> If you have changed banks since last year, please <a href="/en/faq/wie-kann-ich-meine-neue-bankverbindung-bekannt-geben">give us your new bank details</a>.</p>
            HTML,
    ],

    'was-gehort-zu-den-betriebskosten' => [
        'stand' => null,
        'excerpt' => 'They include water, waste collection, chimney sweeping, cleaning, insurance, management and property tax. Repairs are not part of them.',
        'answer' => <<<'HTML'
            <p>Operating costs are the regular costs of running the building. Where the Austrian Tenancy Act (MRG) applies in full, the law contains a complete list of what may be charged (section 21 MRG).</p>
            <h2>These are operating costs</h2>
            <ul><li>water and sewage, including reading and servicing water meters</li><li>waste collection, chimney sweeping, drain clearing and pest control</li><li>electricity for lighting the stairwell, courtyard and other common areas</li><li>insurance against fire, liability and water pipe damage</li><li>insurance against broken glass or storms, if the majority of main tenants agreed</li><li>caretaking and cleaning</li><li>the management fee as set by law</li><li>regular public charges such as property tax</li></ul>
            <p>The costs of shared facilities, such as running the lift, are added to this.</p>
            <h2>These are not operating costs</h2>
            <ul><li>repairs and replacements in the building</li><li>the landlord's bank charges and reminder fees</li><li>electricity and gas in your apartment, if you have your own contract</li></ul>
            <h2>Does the list apply to every apartment?</h2>
            <p>No. If the MRG applies only in part or not at all, the rental agreement decides. In condominiums, the owners share all expenses for the property, including repairs and the reserve fund.</p>
            <h2>How everyone in the building saves</h2>
            <p>Sorting waste properly and reporting water damage quickly keeps costs down for everyone. To cut the costs in your own apartment, see our <a href="/en/faq/welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung">energy-saving tips</a>. For the date of the annual statement, see <a href="/en/faq/wann-erhalte-ich-meine-betriebskostenabrechnung">When will I receive my operating cost statement?</a></p>
            HTML,
    ],

    'wie-melde-ich-meinen-neuen-wohnsitz-an' => [
        'stand' => null,
        'excerpt' => 'Within three days of moving in, at the district office in Vienna or online with ID Austria. You need the registration form and an ID.',
        'answer' => <<<'HTML'
            <p>You have three days after moving in to register your residence. This applies to main and secondary residences. In Vienna, the district office (Magistratisches Bezirksamt) is responsible, elsewhere the municipal office.</p>
            <h2>What you need</h2>
            <ul><li>a completed registration form (Meldezettel) for each person, including children</li><li>the signature of the accommodation provider on the form</li><li>an official photo ID, for example your passport</li></ul>
            <p>You can download the form from our <a href="/en/verwaltung/service?tab=meldezettel">registration form service</a>.</p>
            <h2>Who is the accommodation provider?</h2>
            <p>The person who lets you use the apartment. For a rented apartment this is the landlord or the property management on their behalf, for a sublet it is the main tenant. If you need our signature, please contact us before you move in.</p>
            <h2>How to register</h2>
            <ul><li><strong>Online:</strong> with ID Austria at <a href="https://www.oesterreich.gv.at/de/themen/persoenliche_dokumente_und_bestaetigungen/an__abmeldung_des_wohnsitzes/Seite.1180200">oesterreich.gv.at</a></li><li><strong>In person, by post or through another person</strong> at the registration office</li></ul>
            <p>You cannot register by e-mail or fax. Registration is only possible once you have actually moved in.</p>
            <h2>What else matters when you move</h2>
            <p>Arrange <a href="/en/faq/wie-kann-ich-strom-und-gas-fur-meine-wohnung-anmelden">electricity and gas for the new apartment</a> in good time. If you are leaving a rented apartment, keep an eye on the <a href="/en/faq/wie-kann-ich-meine-wohnung-kundigen">notice period</a>. If you have a dog, register its new address too.</p>
            HTML,
    ],

    'wer-ist-mein-ansprechpartner-bei-schaden-oder-reparaturen' => [
        'stand' => null,
        'excerpt' => 'Report damage in writing using our online form, ideally with photos. If there is danger, call the emergency services or emergency contact first.',
        'answer' => <<<'HTML'
            <p>Our office is your contact. The quickest way is the <a href="/en/verwaltung/service?tab=schadensformular">damage form</a>: you can attach photos, and your report contains all the details we need.</p>
            <h2>What to include</h2>
            <ul><li>address, staircase and door number</li><li>what is damaged and since when</li><li>photos of the damage and the area around it</li><li>whether other apartments are affected</li><li>a phone number and times when someone can enter the apartment</li></ul>
            <h2>Why you should report it quickly</h2>
            <p>Tenants must report serious damage to the building without delay (section 8 MRG). If you wait too long, you may be liable for further damage. Please also report damp walls, leaking pipes and larger cracks straight away.</p>
            <h2>Who pays for the repair?</h2>
            <p>This depends on the damage and on the agreement. In rented apartments, the landlord is usually responsible for serious damage to the building and for significant health risks. Minor maintenance inside the apartment is usually up to the tenant, as is damage the tenant has caused. Please do not hire a company before talking to us, unless there is immediate danger.</p>
            <h2>Access to the apartment</h2>
            <p>Tenants have to allow access for necessary repairs. It helps if you suggest several possible dates right away.</p>
            <p>Not sure whether it is urgent? See <a href="/en/faq/was-zahlt-als-notfall">What counts as an emergency?</a> For damp patches and stains, also read <a href="/en/faq/wie-beuge-ich-schimmelbildung-vor">How to prevent mould</a>.</p>
            HTML,
    ],

    'welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung' => [
        'stand' => null,
        'excerpt' => 'Heating less saves the most: one degree lower cuts heating energy by about six per cent. Good ventilation, clear radiators and short showers help too.',
        'answer' => <<<'HTML'
            <p>Most of the energy used in an apartment goes into heating and hot water. That is where saving pays off most, often without new appliances.</p>
            <h2>Heating</h2>
            <ul><li><strong>One degree less:</strong> this cuts the energy used for heating by about six per cent.</li><li><strong>Do not let rooms go cold:</strong> 19 to 20 degrees is a good guide for living rooms, at least 16 degrees for bedrooms. Colder walls encourage mould.</li><li><strong>Keep radiators clear:</strong> curtains and furniture in front of them hold back the heat.</li><li><strong>Bleed radiators:</strong> if one gurgles or stays cold at the top, there is usually air in it.</li></ul>
            <h2>Ventilation</h2>
            <p>Open the windows fully several times a day, but only for a few minutes. Tilted windows exchange little air but cool down the walls around them. Turn the heating down while you air the room.</p>
            <h2>Hot water</h2>
            <ul><li>shower instead of taking a bath</li><li>use a water-saving shower head</li><li>do not leave the tap running while washing your hands or brushing your teeth</li></ul>
            <h2>Electricity</h2>
            <ul><li>switch devices off completely, for example with a power strip</li><li>only run full loads in the washing machine and dishwasher, and use the eco programme</li><li>cook with a lid on and replace old bulbs with LEDs</li></ul>
            <h2>The tariff matters too</h2>
            <p>Apart from how much you use, the price per kilowatt hour counts. Here is <a href="/en/faq/so-einfach-wechseln-sie-ihren-stromanbieter-in-osterreich">how to switch your electricity provider</a>. Why good ventilation also protects your walls is explained under <a href="/en/faq/wie-beuge-ich-schimmelbildung-vor">How to prevent mould</a>.</p>
            <p>If you own the whole building, insulation, windows and heating make the bigger difference. See our page on <a href="/en/technik/leistung/sanierungskonzepte">renovation concepts</a>.</p>
            HTML,
    ],

    'wie-funktioniert-die-hausordnung' => [
        'stand' => null,
        'excerpt' => 'The house rules cover living together: quiet hours from 10 pm to 6 am, clear stairwells and pets by arrangement. They are displayed in the entrance area.',
        'answer' => <<<'HTML'
            <p>The house rules cover how residents live together. They are displayed in the entrance area, or you receive them when you move in. Rules can differ between buildings, so the version for your building always applies.</p>
            <h2>Quiet hours</h2>
            <p>Quiet hours are from 10 pm to 6 am. During this time, neighbours should not hear music, the TV or the washing machine. If you are planning a party or noisy work, it is best to put up a notice beforehand.</p>
            <h2>Stairwell and corridors</h2>
            <p>Please do not leave anything there, including shoe cabinets, bicycles and prams. Stairwells and corridors are escape routes and must be clear in case of fire. If there is a storage room, use it for bicycles and prams.</p>
            <h2>Pets</h2>
            <p>Pets are allowed by arrangement. Check your rental agreement and ask us before you get one. Small animals that normally live in a cage or aquarium are usually not a problem.</p>
            <h2>Waste and shared rooms</h2>
            <p>Sort your waste and do not leave bulky items next to the bins. Otherwise everyone often pays for the removal through the <a href="/en/faq/was-gehort-zu-den-betriebskosten">operating costs</a>.</p>
            <h2>What if there is a dispute?</h2>
            <p>A calm conversation solves most cases. If that does not help, note the date, time and type of disturbance and <a href="/en/faq/an-wen-kann-ich-mich-bei-weiteren-fragen-wenden">contact us</a>.</p>
            <p>Planning work in your apartment? First read <a href="/en/faq/ich-mochte-eine-bauliche-veranderung-vornehmen-was-ist-erlaubt">which structural changes are allowed</a>.</p>
            HTML,
    ],

    'wie-kann-ich-meine-neue-bankverbindung-bekannt-geben' => [
        'stand' => null,
        'excerpt' => 'Send us your new IBAN in writing with your signature. If you pay by direct debit, please also fill in a new SEPA mandate.',
        'answer' => <<<'HTML'
            <p>Please give us your new account in writing, by post or as a signed letter by e-mail to <a href="mailto:office@bereal-immobilien.at">office@bereal-immobilien.at</a>. The signature protects you from someone else changing your bank details.</p>
            <h2>What the letter must contain</h2>
            <ul><li>your name, address and door number</li><li>the new IBAN and the name of the account holder</li><li>the date from which the new account applies</li><li>your signature</li></ul>
            <h2>If you pay by direct debit</h2>
            <p>We need a new <a href="/en/verwaltung/service?tab=sepa-mandat">SEPA mandate</a> for the new account. Keep the old account open until the first payment has been collected from the new one. If a direct debit is returned, bank charges may apply.</p>
            <h2>If you pay by standing order</h2>
            <p>Then the main thing is to set up the standing order at your new bank. Your IBAN still helps us, for example when we transfer a credit from the <a href="/en/faq/wann-erhalte-ich-meine-betriebskostenabrechnung">operating cost statement</a>.</p>
            <h2>Beware of fraud</h2>
            <p>If you receive an e-mail saying that <em>our</em> account has changed, please do not transfer anything. Call us first on <a href="tel:+4315353619">+43 1 535 36 19</a>.</p>
            <p>Would you like to switch to direct debit for the first time? Here is <a href="/en/faq/wie-richte-ich-eine-einzugsermachtigung-fur-mietzahlungen-ein">how to set up a direct debit</a>.</p>
            HTML,
    ],

    'wie-kann-ich-meine-wohnung-kundigen' => [
        'stand' => null,
        'excerpt' => 'In writing and with your signature, an e-mail is not enough. The notice period is in your agreement, for fixed-term contracts it is usually three months.',
        'answer' => <<<'HTML'
            <p>Notice is only valid in writing and with your signature. A simple e-mail is not enough. It is best to send the letter by registered post with return receipt. It must arrive before the notice period begins, the date of posting does not count.</p>
            <h2>Which notice period applies?</h2>
            <ul><li><strong>Open-ended contract:</strong> the period in the agreement applies, with us it is usually three months. If nothing is agreed, it is usually one month to the end of a month.</li><li><strong>Fixed-term contract covered by the Tenancy Act (MRG):</strong> you can give notice once a year has passed, with three months' notice to the end of a month.</li><li><strong>Fixed-term contract not covered by the MRG:</strong> it usually runs until the agreed end date.</li></ul>
            <p>An example for three months: if the tenancy is to end on 31 December, your notice must reach us by 30 September.</p>
            <h2>What to include</h2>
            <ul><li>your name and address with door number</li><li>the date on which the tenancy is to end</li><li>the signature of everyone named in the rental agreement</li><li>a phone number for arranging the handover and the IBAN for the deposit</li></ul>
            <h2>Until the handover</h2>
            <ul><li>Arrange a handover date with us in good time.</li><li>Clear the apartment and cellar completely and leave them broom-clean.</li><li>Have all keys ready. If one is missing, read <a href="/en/faq/was-tun-bei-schlusselverlust">What to do if you lose your keys</a>.</li><li>The condition of the apartment is recorded in a report at the handover.</li></ul>
            <h2>Also remember</h2>
            <p>Register <a href="/en/faq/wie-melde-ich-meinen-neuen-wohnsitz-an">your new place of residence</a> and sort out <a href="/en/faq/wie-kann-ich-strom-und-gas-fur-meine-wohnung-anmelden">electricity and gas</a>. If you made alterations, check <a href="/en/faq/ich-mochte-eine-bauliche-veranderung-vornehmen-was-ist-erlaubt">whether you have to restore the original condition</a>.</p>
            HTML,
    ],

    'wie-kann-ich-strom-und-gas-fur-meine-wohnung-anmelden' => [
        'stand' => null,
        'excerpt' => 'For apartments we manage, we take care of registering and deregistering. Note the meter readings at the handover and choose your tariff.',
        'answer' => <<<'HTML'
            <p>If we manage your apartment, we register, deregister and transfer electricity, gas and district heating for you. <mark>[Please confirm: does this apply to all apartments, and who chooses the supplier?]</mark> You will find the form with our <a href="/en/verwaltung/service?tab=energieversorgung">energy supply service</a>.</p>
            <h2>Two contracts, two companies</h2>
            <ul><li><strong>Grid operator:</strong> responsible for the lines and meters. In Vienna this is Wiener Netze. You cannot choose the grid operator.</li><li><strong>Supplier:</strong> sells you the electricity or gas. You can choose freely.</li></ul>
            <p>Both contracts must be in place when you move in so that you are supplied.</p>
            <h2>Checklist for moving in</h2>
            <ul><li>read and photograph the meter and its number at the handover</li><li>note the metering point number (Zählpunktnummer), it is on the electricity or gas bill</li><li>choose a supplier and tariff in good time before moving in</li><li>check the first instalment: does it fit your household?</li></ul>
            <h2>Checklist for moving out</h2>
            <ul><li>read the meter on the day of the handover</li><li>inform the supplier and grid operator in good time. The supply contract usually has two weeks' notice, the grid contract usually one month to the end of a month.</li><li>give your new address for the final bill</li></ul>
            <h2>Rented or owned: is there a difference?</h2>
            <p>Not when it comes to registering. The contract is normally held by the person who lives in the apartment and uses the energy. While an apartment is empty, the owner is responsible for the contracts.</p>
            <h2>Which tariff is right?</h2>
            <p>The <a href="https://www.e-control.at/unsere-services/tarifkalkulator">E-Control tariff calculator</a> offers an independent comparison. You can also change later, see <a href="/en/faq/so-einfach-wechseln-sie-ihren-stromanbieter-in-osterreich">How to switch your electricity provider</a>. And do not forget to <a href="/en/faq/wie-melde-ich-meinen-neuen-wohnsitz-an">register your residence</a> after moving in.</p>
            HTML,
    ],

    'wie-beuge-ich-schimmelbildung-vor' => [
        'stand' => null,
        'excerpt' => 'Mould needs moisture. Air your rooms briefly and fully several times a day, heat every room and keep humidity below 55 per cent.',
        'answer' => <<<'HTML'
            <p>Mould grows where it is permanently damp, usually on cold outside walls, in corners and behind furniture. Dry air and warm walls prevent it.</p>
            <h2>Let the moisture out</h2>
            <ul><li>Open the windows fully for a few minutes several times a day, ideally on opposite sides.</li><li>Air the room right after showering and cooking, and keep the door to other rooms closed.</li><li>Do not leave windows tilted all the time. The wall around them cools down and becomes damp.</li><li>If possible, do not dry laundry in the apartment. Large numbers of houseplants also release moisture.</li></ul>
            <h2>Keep the walls warm</h2>
            <ul><li>Heat rooms you rarely use as well.</li><li>Leave some space between large furniture and outside walls.</li></ul>
            <h2>Measure the humidity</h2>
            <p>A simple hygrometer costs little. If it regularly shows more than 55 per cent in winter, air the rooms more often.</p>
            <h2>Check the joints in the bathroom</h2>
            <p>Silicone and acrylic joints do not last forever. If they crack, water gets into the wall. Replace damaged joints in good time.</p>
            <h2>There is already mould: what now?</h2>
            <p>Take photos and <a href="/en/faq/wer-ist-mein-ansprechpartner-bei-schaden-oder-reparaturen">report the damage in writing right away</a>, before you paint over anything. Tenants usually have to remove surface mould themselves. If it is inside the wall or caused by a leaking pipe, the landlord is usually responsible. That is why finding the cause comes first.</p>
            <p>Airing properly and saving energy go well together: <a href="/en/faq/welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung">energy-saving tips</a>.</p>
            HTML,
    ],

    'was-tun-bei-schlusselverlust' => [
        'stand' => null,
        'excerpt' => 'Report the loss immediately. If the key belongs to a master key system, several lock cylinders may have to be replaced.',
        'answer' => <<<'HTML'
            <p>Please report the loss right away on <a href="tel:+4315353619">+43 1 535 36 19</a>, even if you are still looking. The sooner we know, the easier it is to prevent misuse.</p>
            <h2>What we need to know</h2>
            <ul><li>which key is missing: front door, apartment, cellar or letterbox</li><li>when and where you lost it</li><li>whether anything with it showed your address</li><li>whether it was stolen. If so, report the theft to the police.</li></ul>
            <h2>Does the lock have to be replaced?</h2>
            <p>That depends on the key. If it only fits your apartment, a new cylinder is usually enough. If it belongs to a master key system for the whole building, several cylinders may be affected. In that case, please do not have anything copied or replaced yourself, but talk to us first.</p>
            <h2>Who pays?</h2>
            <p>Usually the person who lost the key. The landlord can ask for the cost of new keys or a new lock. This can be different if it is proven that the lost key cannot be misused.</p>
            <p>Ask your household or liability insurer. Some policies cover the loss of keys that belong to others.</p>
            <h2>Locked out?</h2>
            <p>Ask the locksmith for the total price on the phone. A locked door is not an emergency as long as nobody is in danger. More under <a href="/en/faq/was-zahlt-als-notfall">What counts as an emergency?</a></p>
            <p>When you move out, you have to return all keys, including copies. What else to consider is explained under <a href="/en/faq/wie-kann-ich-meine-wohnung-kundigen">How to terminate your tenancy</a>.</p>
            HTML,
    ],

    'wie-ist-der-aktuelle-stand-bei-der-diskussion-um-wertsicherungsklauseln-in-mietvertragen' => [
        'stand' => '2026-12-27',
        'excerpt' => 'Since 1 January 2026, a new law has set out when and by how much residential rents may rise and how far back repayment claims can reach.',
        'answer' => <<<'HTML'
            <p>The announced legislation is here: the Rent Indexation Act (Mieten-Wertsicherungsgesetz, MieWeG) has applied since 1 January 2026. It limits when and by how much residential rents may rise, including under existing contracts. It also sets out how far back repayment claims can reach.</p>
            <h2>Which contracts does it cover?</h2>
            <p>Main leases and subleases of apartments to which the Austrian Tenancy Act (MRG) applies in full or in part. The limits do not cover business premises. Nor do they cover tenancies that fall outside the MRG altogether, for example in many one- and two-family houses.</p>
            <h2>When and by how much may the rent rise?</h2>
            <ul><li><strong>Once a year:</strong> an increase is only possible on 1 April, at the earliest in the year after the contract was signed.</li><li><strong>Only half of inflation above three per cent:</strong> the average inflation of the previous year counts. Anything above three per cent counts by half. With 4 per cent inflation, the rent can rise by no more than 3.5 per cent.</li><li><strong>First increase in proportion:</strong> only the full months that passed in the previous year since the contract was signed count.</li><li><strong>Additional cap:</strong> if the rent level is restricted by law, for example by the guideline rent (Richtwert), the limit on 1 April 2026 was 1 per cent. On 1 April 2027 it is 2 per cent.</li></ul>
            <p>An increase still requires a valid indexation clause in the contract. If the contract provides for less, that remains the case.</p>
            <h2>What about old clauses and repayments?</h2>
            <p>If a clause in a contract from before 2026 is invalid, tenants can generally reclaim payments from no more than five years. The claim expires three years after they learn of the invalidity and of the claim. Exceptions include claims already before a court before 2026 and clauses that are unfair under EU law.</p>
            <h2>What has the Supreme Court decided?</h2>
            <p>The debate began with judgments in proceedings brought by associations. Among other things, they objected to clauses that did not rule out an increase in the first two months. In July 2025 the Supreme Court (OGH) ruled in favour of the landlord's side in an individual case: this two-month rule in the Consumer Protection Act does not cover longer-running tenancies (10 Ob 15/25s). Other flaws in a clause can still matter.</p>
            <h2>New: longer minimum fixed term</h2>
            <p>Since 2026, new fixed-term residential contracts covered by the MRG must run for at least five years if the landlord is a business. For private landlords it is still three years.</p>
            <h2>What you can do now</h2>
            <ul><li><strong>As a landlord:</strong> have existing clauses and the next increase checked. New contracts should be in line with the MieWeG.</li><li><strong>As a tenant:</strong> compare the increase with the clause and date in your contract and ask if anything is unclear.</li></ul>
            <p>This overview does not replace legal advice, as every contract has to be checked individually. The text of the law is available in the <a href="https://www.ris.bka.gv.at/eli/bgbl/I/2025/114">federal legal information system</a> (in German). We support owners as part of our <a href="/en/verwaltung/leistung/hauseigentum-zinshaus">apartment building management</a>. Besides the rent, <a href="/en/faq/was-gehort-zu-den-betriebskosten">operating costs</a> change too, and separate rules apply to them.</p>
            HTML,
    ],

    'so-einfach-wechseln-sie-ihren-stromanbieter-in-osterreich' => [
        'stand' => null,
        'excerpt' => 'Compare tariffs, sign up online, done: the new provider cancels your old contract. Switching takes three weeks at most and costs nothing.',
        'answer' => <<<'HTML'
            <p>You compare tariffs and sign up online, and the new provider does the rest. The switch may take no more than three weeks and costs nothing. Your electricity supply is not interrupted.</p>
            <h2>Three steps to a new provider</h2>
            <h3>1. Check your consumption and contract</h3>
            <p>Your last annual bill shows your consumption in kilowatt hours, the metering point number (Zählpunktnummer) and your current tariff. Check whether you are still tied to your contract. Households can usually cancel with two weeks' notice, or for the first time at the end of the first year if there is a minimum term.</p>
            <h3>2. Compare tariffs</h3>
            <p>The <a href="https://www.e-control.at/unsere-services/tarifkalkulator">E-Control tariff calculator</a> is independent and free. All you need is your postcode and annual consumption. Look at:</p>
            <ul><li>the price without the new-customer bonus, which usually only applies in the first year</li><li>the price guarantee and how long it lasts</li><li>fixed or variable prices</li><li>the minimum term and notice period</li></ul>
            <h3>3. Sign up online</h3>
            <p>With your authorisation, the new provider cancels the old contract. Do not cancel it yourself, so that the dates do not clash.</p>
            <h2>What stays the same</h2>
            <p>The meter, the lines and the grid operator stay the same, in Vienna this is Wiener Netze. Grid costs do not depend on your provider. You can therefore only save on the energy price.</p>
            <h2>When is it worth switching?</h2>
            <p>Compare once a year, especially when the new-customer bonus ends or your provider announces a price increase. The same tariff can be much more expensive in the second year.</p>
            <h2>Can tenants choose their provider?</h2>
            <p>Yes, if the electricity contract is in your name. You do not need the landlord's consent. Only the electricity for the stairwell and lift is paid for by the building, see <a href="/en/faq/was-gehort-zu-den-betriebskosten">operating costs</a>.</p>
            <p>Are you just moving in? Then first read <a href="/en/faq/wie-kann-ich-strom-und-gas-fur-meine-wohnung-anmelden">How to register electricity and gas</a>. To use less as well, see our <a href="/en/faq/welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung">energy-saving tips</a>.</p>
            HTML,
    ],

    'kurzzeitvermietung-in-der-eu-was-die-neuen-regeln-fur-sie-jetzt-bedeuten' => [
        'stand' => '2026-12-27',
        'excerpt' => 'The EU regulation has applied since May 2026. In Vienna, homes listed on online platforms need their own registration number from 1 January 2027.',
        'answer' => <<<'HTML'
            <p>The EU regulation on short-term rentals has applied since 20 May 2026. Vienna has passed its own law to go with it: from 1 January 2027, every home let short-term on platforms such as Airbnb or Booking needs a registration number.</p>
            <h2>Key dates in Vienna</h2>
            <ul><li><strong>1 January 2027:</strong> registration becomes mandatory.</li><li><strong>1 April 2027:</strong> homes that were already listed at the start of the year must be registered by this date. The number must also be shown in the listing by then.</li></ul>
            <h2>Who has to register?</h2>
            <p>Anyone who lets furnished accommodation in Vienna short-term for payment through an online platform. It does not matter whether you let commercially or privately, regularly or only occasionally. Each apartment is registered separately.</p>
            <h2>How registration works</h2>
            <p>You register online with the City of Vienna. Among other things, you enter the exact address, the type of accommodation, the number of beds and your personal details. You are also asked for the legal basis for the letting under building law. You receive the number as soon as you have entered the data. The authority can ask for evidence later.</p>
            <h2>The number alone is not enough</h2>
            <p>Registration does not replace a permit. Under the Vienna Building Code:</p>
            <ul><li><strong>Up to 90 days per calendar year:</strong> you may let your own home without a special permit if you do not give up your residence there permanently and do not let another apartment in Vienna in this way.</li><li><strong>Beyond that:</strong> outside residential zones (Wohnzonen) you need a special permit, which is granted for five years at most.</li><li><strong>In residential zones:</strong> such a permit is not available.</li></ul>
            <h2>Other obligations</h2>
            <ul><li><strong>Local tax (Ortstaxe):</strong> currently 5 per cent of the price of the stay, 8 per cent from 1 July 2027.</li><li><strong>Consent:</strong> tenants usually need the landlord's permission. In condominiums, the consent of the co-owners may be required.</li></ul>
            <h2>What are the penalties?</h2>
            <p>Breaches of the registration law can cost up to 50,000 euros, and at least 2,000 euros for repeat offences. Platforms must remove listings without a valid number.</p>
            <h2>And outside Vienna?</h2>
            <p>Each federal state decides on its own registration procedure. Ask your municipality or the state authorities.</p>
            <p>More information is available from the <a href="https://www.wien.gv.at/wirtschaft/privat-vermieten-touristische-zwecke">City of Vienna</a> (in German). For many owners, longer-term letting is the simpler option. We can help with our <a href="/en/verwaltung/leistung/verwaltung-einzelner-wohnungen-oder-wohnungseigentumspakete">management of individual apartments</a>. Which rules then apply to rent increases is explained under <a href="/en/faq/wie-ist-der-aktuelle-stand-bei-der-diskussion-um-wertsicherungsklauseln-in-mietvertragen">Indexation in rental agreements</a>.</p>
            HTML,
    ],

    'wie-finde-ich-die-passende-hausverwaltung-fur-meine-immobilie' => [
        'stand' => null,
        'excerpt' => 'Look for experience with your type of property, a fixed contact person, a clear fee and statements you can follow.',
        'answer' => <<<'HTML'
            <p>A good property manager knows your type of property, is easy to reach and is open about costs. Get two or three offers and compare not only the price but also the services included.</p>
            <h2>What kind of management do you need?</h2>
            <ul><li><strong>Apartment building (Zinshaus):</strong> experience in tenancy law matters here, from setting rents to operating cost statements. More about <a href="/en/verwaltung/leistung/hauseigentum-zinshaus">managing apartment buildings</a>.</li><li><strong>Condominium:</strong> well-run owners' meetings, a sufficient reserve fund and forward planning are important. More about <a href="/en/verwaltung/leistung/wohnungseigentum">condominiums</a>.</li><li><strong>Single rented apartment:</strong> ask whether finding tenants and handovers are included. More about <a href="/en/verwaltung/leistung/verwaltung-einzelner-wohnungen-oder-wohnungseigentumspakete">managing individual apartments</a>.</li></ul>
            <h2>Questions for the first meeting</h2>
            <ul><li>Who is my contact person, and who stands in for them?</li><li>How many buildings does this person look after?</li><li>What is included in the fee, and what is charged separately?</li><li>How are repairs awarded, and from what amount do you get several quotes?</li><li>How often is the building inspected?</li><li>How do I receive statements and receipts?</li></ul>
            <h2>Warning signs</h2>
            <p>Be careful with strikingly low flat fees and many extras, evasive answers about commissions and contracts that are hard to get out of.</p>
            <h2>How does a change work?</h2>
            <p>In a condominium, the owners have to pass a resolution. Notice can usually be given three months before the end of the accounting period. If you are the sole owner, your management contract applies. The previous manager then hands over documents, accounts and statements. If you <a href="/en/verwaltung/service?tab=hausverwaltung-wechseln">move to be real</a>, we guide you through every step.</p>
            <p>Would you like to get to know us? Here is <a href="/en/faq/an-wen-kann-ich-mich-bei-weiteren-fragen-wenden">how to reach us</a>.</p>
            HTML,
    ],

];
