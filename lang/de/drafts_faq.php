<?php

/*
 * Proposed FAQ articles (2026-12-27) by the slug of the question, shown while the switch at the bottom of the screen is on
 * "Neuer Text"; see App\Services\TextDrafts. The excerpt is the short answer on the overview and the search description.
 * <mark>[…]</mark> is a fact the client still has to confirm.
 */
return [

    'wie-richte-ich-eine-einzugsermachtigung-fur-mietzahlungen-ein' => [
        'stand' => null,
        'excerpt' => 'Am einfachsten geht es mit einem SEPA-Lastschriftmandat: Formular ausfüllen, unterschreiben und an uns schicken. Wir buchen die Miete dann monatlich ab.',
        'answer' => <<<'HTML'
            <p>Mit einem SEPA-Lastschriftmandat ziehen wir Miete und Betriebskosten jeden Monat von Ihrem Konto ein. Sie müssen keinen Dauerauftrag anlegen und ihn auch nicht anpassen, wenn sich der Betrag ändert.</p>
            <h2>So richten Sie den Einzug ein</h2>
            <ul><li>Laden Sie das <a href="/verwaltung/service?tab=sepa-mandat">Formular für das SEPA-Mandat</a> herunter.</li><li>Tragen Sie Name, Adresse der Wohnung und IBAN ein.</li><li>Unterschreiben Sie das Formular. Unterschreiben muss, wem das Konto gehört.</li><li>Schicken Sie es per Post oder eingescannt an <a href="mailto:office@bereal-immobilien.at">office@bereal-immobilien.at</a>.</li></ul>
            <p>Überweisen Sie die Miete weiter selbst, bis der erste Einzug auf Ihrem Konto sichtbar ist. So entsteht in der Umstellung kein Rückstand.</p>
            <h2>Kann ich das Mandat widerrufen?</h2>
            <p>Ja, jederzeit. Einer einzelnen Abbuchung können Sie außerdem binnen acht Wochen bei Ihrer Bank widersprechen. Die Miete selbst bleibt trotzdem fällig: Melden Sie sich bei einem falschen Betrag daher am besten zuerst bei uns.</p>
            <h2>Neues Konto?</h2>
            <p>Dann brauchen wir ein neues Mandat. Wie das geht, steht unter <a href="/faq/wie-kann-ich-meine-neue-bankverbindung-bekannt-geben">Neue Bankverbindung bekannt geben</a>. Woraus sich der monatliche Betrag neben der Miete zusammensetzt, erklären wir unter <a href="/faq/was-gehort-zu-den-betriebskosten">Was gehört zu den Betriebskosten?</a></p>
            HTML,
    ],

    'was-zahlt-als-notfall' => [
        'stand' => null,
        'excerpt' => 'Ein Notfall ist alles, was Menschen gefährdet oder das Haus sofort schwer beschädigt: Gasgeruch, Brand, Wasserrohrbruch oder herabfallende Bauteile.',
        'answer' => <<<'HTML'
            <p>Ein Notfall liegt vor, wenn Menschen in Gefahr sind oder ohne sofortiges Handeln ein großer Schaden am Haus entsteht. Rufen Sie bei Gefahr immer zuerst die Einsatzkräfte und erst danach uns.</p>
            <h2>Diese Fälle können nicht warten</h2>
            <ul><li>Gasgeruch oder Brand</li><li>Wasserrohrbruch oder Wasser, das sich nicht abdrehen lässt</li><li>Stromausfall im gesamten Haus</li><li>Ausfall der Heizung im Winter</li><li>lose oder herabfallende Bauteile, zum Beispiel nach einem Sturm</li><li>Personen, die im Aufzug eingeschlossen sind</li></ul>
            <h2>Wichtige Nummern</h2>
            <ul><li><strong>122</strong> Feuerwehr</li><li><strong>133</strong> Polizei</li><li><strong>144</strong> Rettung</li><li><strong>112</strong> Euro-Notruf</li><li><strong>128</strong> Gas-Notruf bei Gasgeruch</li><li><strong>0800 500 600</strong> Stromstörung im Netz der Wiener Netze</li></ul>
            <p>Den Notdienst für Ihr Haus finden Sie auf der Hausinformationstafel, weitere Nummern beim <a href="/verwaltung/service?tab=schadensformular">Schadensformular</a>.</p>
            <h2>Was Sie sofort tun können</h2>
            <ul><li><strong>Bei Gasgeruch:</strong> Fenster öffnen, keine Lichtschalter und keine Klingel betätigen, kein offenes Feuer, das Haus verlassen und von draußen telefonieren.</li><li><strong>Bei Wasseraustritt:</strong> Hauptabsperrhahn der Wohnung schließen, elektrische Geräte im nassen Bereich nicht berühren und die Nachbarn darunter warnen.</li><li><strong>Bei Stromausfall:</strong> Prüfen, ob nur Ihre Wohnung betroffen ist. Dann hilft oft schon ein Blick in den Sicherungskasten.</li></ul>
            <h2>Was kein Notfall ist</h2>
            <p>Ein tropfender Wasserhahn, eine defekte Lampe im Stiegenhaus oder eine klemmende Tür sind ärgerlich, haben aber bis zum nächsten Werktag Zeit. Wie Sie solche Schäden melden, lesen Sie unter <a href="/faq/wer-ist-mein-ansprechpartner-bei-schaden-oder-reparaturen">Ansprechpartner bei Schäden und Reparaturen</a>.</p>
            HTML,
    ],

    'an-wen-kann-ich-mich-bei-weiteren-fragen-wenden' => [
        'stand' => null,
        'excerpt' => 'Sie erreichen uns unter +43 1 535 36 19 und office@bereal-immobilien.at, Montag bis Donnerstag 8 bis 16 Uhr, Freitag 8 bis 12 Uhr.',
        'answer' => <<<'HTML'
            <p>Sie erreichen unser Büro unter <a href="tel:+4315353619">+43 1 535 36 19</a> oder per E-Mail an <a href="mailto:office@bereal-immobilien.at">office@bereal-immobilien.at</a>.</p>
            <h2>Bürozeiten</h2>
            <ul><li>Montag bis Donnerstag: 8:00 bis 16:00 Uhr</li><li>Freitag: 8:00 bis 12:00 Uhr</li></ul>
            <p>Unsere Adresse ist Franz-Josefs-Kai 65, 1010 Wien.</p>
            <h2>Der schnellste Weg für Ihr Anliegen</h2>
            <ul><li><strong>Schaden im Haus oder in der Wohnung:</strong> über das <a href="/verwaltung/service?tab=schadensformular">Schadensformular</a>, am besten mit Fotos</li><li><strong>Gefahr oder großer Schaden:</strong> siehe <a href="/faq/was-zahlt-als-notfall">Was zählt als Notfall?</a></li><li><strong>Neues Konto:</strong> siehe <a href="/faq/wie-kann-ich-meine-neue-bankverbindung-bekannt-geben">Neue Bankverbindung bekannt geben</a></li><li><strong>Kündigung:</strong> schriftlich mit Unterschrift, siehe <a href="/faq/wie-kann-ich-meine-wohnung-kundigen">Wohnung kündigen</a></li><li><strong>Alles andere:</strong> über unser <a href="/kontakt">Kontaktformular</a></li></ul>
            <h2>Diese Angaben helfen uns</h2>
            <p>Nennen Sie bitte immer Ihren Namen, die Adresse des Hauses und die Türnummer. Wenn Sie uns schreiben, geben Sie auch eine Telefonnummer für Rückfragen an. Wer bei uns wofür zuständig ist, sehen Sie auf der <a href="/team">Teamseite</a>.</p>
            HTML,
    ],

    'ich-mochte-eine-bauliche-veranderung-vornehmen-was-ist-erlaubt' => [
        'stand' => null,
        'excerpt' => 'Kleine Verschönerungen sind meist frei. Größere Umbauten zeigen Sie uns vorher schriftlich an, im Wohnungseigentum zählen auch die Miteigentümer.',
        'answer' => <<<'HTML'
            <p>Ausmalen, Bilder aufhängen oder Möbel montieren dürfen Sie in der Regel ohne Rückfrage. Alles, was die Substanz, die Leitungen oder das Aussehen des Hauses betrifft, klären Sie bitte vorher mit uns.</p>
            <h2>Was Sie vorab anfragen müssen</h2>
            <ul><li>Wände entfernen, versetzen oder durchbrechen</li><li>Bad oder Küche verlegen, Leitungen für Wasser, Gas oder Strom ändern</li><li>Bodenbeläge fix verlegen oder entfernen</li><li>Fenster, Wohnungstüre oder Heizung tauschen</li><li>Klimagerät, Markise oder Satellitenschüssel an der Fassade anbringen</li></ul>
            <h2>Regeln für Mietwohnungen</h2>
            <p>Gilt das Mietrechtsgesetz (MRG) für Ihre Wohnung in vollem Umfang, müssen Sie wesentliche Veränderungen anzeigen. Lehnt der Vermieter nicht binnen zwei Monaten ab, gilt die Zustimmung als erteilt (§ 9 MRG). Bei manchen Arbeiten, etwa an Sanitäranlagen oder zum Energiesparen, kann er sie nur eingeschränkt verweigern. In anderen Fällen kann er verlangen, dass Sie beim Auszug den alten Zustand wiederherstellen. Für alle übrigen Wohnungen zählt vor allem, was im Mietvertrag steht.</p>
            <h2>Regeln für Eigentumswohnungen</h2>
            <p>Kann der Umbau die Interessen anderer beeinträchtigen, brauchen Sie die Zustimmung aller Miteigentümer (§ 16 WEG). Für einige Vorhaben gibt es eine Erleichterung, zum Beispiel für einbruchsichere Türen, Beschattung, langsames Laden von E-Autos oder kleine Photovoltaikanlagen am Balkon: Verständigen Sie die anderen ordnungsgemäß und widerspricht niemand binnen zwei Monaten, gilt die Zustimmung als erteilt.</p>
            <h2>So stellen Sie die Anfrage</h2>
            <p>Schicken Sie uns ein formloses Schreiben mit einer Beschreibung, einer Skizze oder einem Plan und dem geplanten Termin. Nennen Sie auch die Firma, die die Arbeiten ausführt. Manche Umbauten brauchen zusätzlich eine Bewilligung der Baubehörde. Beginnen Sie erst, wenn alle Zustimmungen vorliegen.</p>
            <p>Für Bohr- und Stemmarbeiten gelten die Ruhezeiten im Haus, siehe <a href="/faq/wie-funktioniert-die-hausordnung">Hausordnung</a>. Bei größeren Vorhaben unterstützt Sie <a href="/technik">be real Technik</a>.</p>
            HTML,
    ],

    'wann-erhalte-ich-meine-betriebskostenabrechnung' => [
        'stand' => null,
        'excerpt' => 'In der Regel zwischen Mai und Juli für das vergangene Jahr. Gilt das Mietrechtsgesetz in vollem Umfang, muss die Abrechnung bis 30. Juni vorliegen.',
        'answer' => <<<'HTML'
            <p>Sie erhalten die Abrechnung für das vergangene Jahr in der Regel zwischen Mai und Juli, per Post oder auf Wunsch digital. Gilt das Mietrechtsgesetz (MRG) für Ihre Wohnung in vollem Umfang, muss sie bis spätestens 30. Juni vorliegen (§ 21 MRG).</p>
            <h2>Warum gibt es eine Abrechnung?</h2>
            <p>Während des Jahres zahlen Sie jeden Monat einen gleichbleibenden Betrag, das Akonto. Es richtet sich nach den Kosten des Vorjahres. Einmal im Jahr stellen wir die tatsächlichen Kosten gegenüber. Daraus ergibt sich ein Guthaben oder eine Nachzahlung.</p>
            <h2>Wann wird der Betrag fällig?</h2>
            <p>Im Vollanwendungsbereich des MRG zum übernächsten Zinstermin nach der Abrechnung. Liegt sie am 30. Juni vor, ist das der 5. August.</p>
            <h2>Ich bin während des Jahres ein- oder ausgezogen</h2>
            <p>Im Vollanwendungsbereich des MRG zählt, wer bei Fälligkeit Mieter der Wohnung ist. Diese Person zahlt die Nachzahlung oder bekommt das Guthaben, auch wenn sie nicht das ganze Jahr dort gewohnt hat. In anderen Mietverhältnissen gilt die Regelung im Vertrag.</p>
            <h2>Kann ich die Belege sehen?</h2>
            <p>Ja. Hauptmieter dürfen im Vollanwendungsbereich die Belege einsehen und auf eigene Kosten Kopien verlangen. Vereinbaren Sie dafür bitte einen Termin mit uns. Bei Streit über die Abrechnung ist in Wien die Schlichtungsstelle (MA 50) zuständig.</p>
            <p>Welche Posten in der Abrechnung stehen dürfen, lesen Sie unter <a href="/faq/was-gehort-zu-den-betriebskosten">Was gehört zu den Betriebskosten?</a> Haben Sie seit dem letzten Jahr die Bank gewechselt, <a href="/faq/wie-kann-ich-meine-neue-bankverbindung-bekannt-geben">geben Sie uns bitte Ihr neues Konto bekannt</a>.</p>
            HTML,
    ],

    'was-gehort-zu-den-betriebskosten' => [
        'stand' => null,
        'excerpt' => 'Dazu zählen unter anderem Wasser, Müll, Rauchfangkehrer, Hausreinigung, Versicherungen, Verwaltung und Grundsteuer. Reparaturen gehören nicht dazu.',
        'answer' => <<<'HTML'
            <p>Betriebskosten sind die laufenden Kosten für den Betrieb des Hauses. Im Vollanwendungsbereich des Mietrechtsgesetzes (MRG) zählt das Gesetz abschließend auf, was verrechnet werden darf (§ 21 MRG).</p>
            <h2>Das sind Betriebskosten</h2>
            <ul><li>Wasser und Abwasser, auch das Ablesen und Warten von Wasserzählern</li><li>Müllabfuhr, Rauchfangkehrer, Kanalräumung und Schädlingsbekämpfung</li><li>Strom für das Licht in Stiegenhaus, Hof und anderen allgemeinen Flächen</li><li>Versicherungen gegen Feuer, Haftpflicht und Leitungswasserschäden</li><li>Versicherungen gegen Glasbruch oder Sturm, wenn die Mehrheit der Hauptmieter zugestimmt hat</li><li>Hausbetreuung und Reinigung</li><li>Verwaltungshonorar in gesetzlicher Höhe</li><li>laufende öffentliche Abgaben wie die Grundsteuer</li></ul>
            <p>Dazu kommen die Kosten von Gemeinschaftsanlagen, zum Beispiel für den Betrieb des Aufzugs.</p>
            <h2>Das sind keine Betriebskosten</h2>
            <ul><li>Reparaturen und Erneuerungen am Haus</li><li>Bankspesen und Mahnkosten des Vermieters</li><li>Strom und Gas in Ihrer Wohnung, wenn Sie dafür einen eigenen Vertrag haben</li></ul>
            <h2>Gilt die Liste für jede Wohnung?</h2>
            <p>Nein. Fällt Ihre Wohnung nur teilweise oder gar nicht unter das MRG, kommt es auf den Mietvertrag an. Im Wohnungseigentum teilen sich die Eigentümer alle Aufwendungen für die Liegenschaft, auch jene für Reparaturen und Rücklage.</p>
            <h2>So sparen alle im Haus</h2>
            <p>Richtig getrennter Müll und rasch gemeldete Wasserschäden halten die Kosten für alle niedrig. Die Kosten in der eigenen Wohnung senken Sie mit unseren <a href="/faq/welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung">Tipps zum Energiesparen</a>. Wann die Jahresabrechnung kommt, steht unter <a href="/faq/wann-erhalte-ich-meine-betriebskostenabrechnung">Wann erhalte ich meine Betriebskostenabrechnung?</a></p>
            HTML,
    ],

    'wie-melde-ich-meinen-neuen-wohnsitz-an' => [
        'stand' => null,
        'excerpt' => 'Binnen drei Tagen nach dem Einzug, in Wien beim Magistratischen Bezirksamt oder online mit ID Austria. Sie brauchen Meldezettel und Ausweis.',
        'answer' => <<<'HTML'
            <p>Nach dem Einzug haben Sie drei Tage Zeit, Ihren Wohnsitz anzumelden. Das gilt für Haupt- und Nebenwohnsitze. In Wien ist das Magistratische Bezirksamt zuständig, außerhalb das Gemeindeamt.</p>
            <h2>Das brauchen Sie</h2>
            <ul><li>einen ausgefüllten Meldezettel für jede Person, auch für Kinder</li><li>die Unterschrift des Unterkunftgebers auf dem Meldezettel</li><li>einen amtlichen Lichtbildausweis, zum Beispiel den Reisepass</li></ul>
            <p>Das Formular können Sie bei unserem <a href="/verwaltung/service?tab=meldezettel">Service zum Meldezettel</a> herunterladen.</p>
            <h2>Wer ist der Unterkunftgeber?</h2>
            <p>Das ist, wer Ihnen die Wohnung überlässt. Bei einer Mietwohnung ist es der Vermieter oder in dessen Vertretung die Hausverwaltung, bei Untermiete der Hauptmieter. Melden Sie sich am besten schon vor dem Einzug bei uns, wenn Sie unsere Unterschrift brauchen.</p>
            <h2>So melden Sie sich an</h2>
            <ul><li><strong>Online:</strong> mit ID Austria über <a href="https://www.oesterreich.gv.at/de/themen/persoenliche_dokumente_und_bestaetigungen/an__abmeldung_des_wohnsitzes/Seite.1180200">oesterreich.gv.at</a></li><li><strong>Persönlich, per Post oder durch eine andere Person</strong> bei der Meldebehörde</li></ul>
            <p>Eine Anmeldung per E-Mail oder Fax ist nicht möglich. Anmelden können Sie sich erst, wenn Sie tatsächlich eingezogen sind.</p>
            <h2>Was beim Umzug noch wichtig ist</h2>
            <p>Kümmern Sie sich rechtzeitig um <a href="/faq/wie-kann-ich-strom-und-gas-fur-meine-wohnung-anmelden">Strom und Gas für die neue Wohnung</a>. Verlassen Sie eine Mietwohnung, beachten Sie die <a href="/faq/wie-kann-ich-meine-wohnung-kundigen">Kündigungsfrist</a>. Haben Sie einen Hund, melden Sie auch ihn um.</p>
            HTML,
    ],

    'wer-ist-mein-ansprechpartner-bei-schaden-oder-reparaturen' => [
        'stand' => null,
        'excerpt' => 'Melden Sie Schäden schriftlich über unser Online-Formular, am besten mit Fotos. Bei Gefahr rufen Sie zuerst die Einsatzkräfte oder den Notdienst.',
        'answer' => <<<'HTML'
            <p>Ihr Ansprechpartner ist unser Büro. Am schnellsten geht es über das <a href="/verwaltung/service?tab=schadensformular">Schadensformular</a>: Dort können Sie Fotos anhängen, und Ihre Meldung enthält gleich alle Angaben, die wir brauchen.</p>
            <h2>Das gehört in die Meldung</h2>
            <ul><li>Adresse, Stiege und Türnummer</li><li>was beschädigt ist und seit wann</li><li>Fotos vom Schaden und von der Umgebung</li><li>ob weitere Wohnungen betroffen sind</li><li>eine Telefonnummer und Zeiten, zu denen jemand in die Wohnung kann</li></ul>
            <h2>Warum Sie rasch melden sollten</h2>
            <p>Ernste Schäden am Haus müssen Mieter ohne Verzug melden (§ 8 MRG). Wer zu lange wartet, kann für Folgeschäden haften. Melden Sie daher auch feuchte Wände, undichte Leitungen und größere Risse gleich.</p>
            <h2>Wer bezahlt die Reparatur?</h2>
            <p>Das hängt vom Schaden und vom Vertrag ab. Für ernste Schäden am Haus und erhebliche Gefahren für die Gesundheit ist in Mietwohnungen in der Regel der Vermieter zuständig. Kleinere Wartungen in der Wohnung sind meist Sache der Mieter, ebenso Schäden, die sie selbst verursacht haben. Beauftragen Sie bitte keine Firma, bevor Sie mit uns gesprochen haben, außer es ist Gefahr im Verzug.</p>
            <h2>Zutritt zur Wohnung</h2>
            <p>Für notwendige Reparaturen müssen Mieter den Zutritt ermöglichen. Geben Sie uns am besten gleich mehrere mögliche Termine bekannt.</p>
            <p>Unsicher, ob es eilt? Die Übersicht <a href="/faq/was-zahlt-als-notfall">Was zählt als Notfall?</a> hilft weiter. Bei feuchten Stellen und Flecken lesen Sie auch <a href="/faq/wie-beuge-ich-schimmelbildung-vor">Schimmel vorbeugen</a>.</p>
            HTML,
    ],

    'welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung' => [
        'stand' => null,
        'excerpt' => 'Am meisten bringt weniger Heizwärme: Ein Grad weniger spart rund sechs Prozent. Dazu kommen richtiges Lüften, freie Heizkörper und kurze Duschen.',
        'answer' => <<<'HTML'
            <p>Der größte Teil der Energie in einer Wohnung geht in Heizung und Warmwasser. Dort zahlt sich Sparen am meisten aus, oft ohne neue Geräte.</p>
            <h2>Heizen</h2>
            <ul><li><strong>Ein Grad weniger:</strong> Das senkt den Verbrauch für die Heizung um rund sechs Prozent.</li><li><strong>Nicht auskühlen lassen:</strong> In Wohnräumen sind 19 bis 20 Grad ein guter Richtwert, im Schlafzimmer mindestens 16 Grad. Kältere Wände begünstigen Schimmel.</li><li><strong>Heizkörper frei halten:</strong> Vorhänge und Möbel davor halten die Wärme zurück.</li><li><strong>Entlüften:</strong> Wenn ein Heizkörper gluckert oder oben kalt bleibt, ist meist Luft darin.</li></ul>
            <h2>Lüften</h2>
            <p>Öffnen Sie die Fenster mehrmals täglich ganz, aber nur für einige Minuten. Gekippte Fenster tauschen wenig Luft aus, kühlen aber die Wände rundherum ab. Drehen Sie die Heizung während des Lüftens zurück.</p>
            <h2>Warmwasser</h2>
            <ul><li>Duschen statt baden</li><li>einen Sparduschkopf verwenden</li><li>beim Händewaschen und Zähneputzen das Wasser nicht laufen lassen</li></ul>
            <h2>Strom</h2>
            <ul><li>Geräte ganz ausschalten, zum Beispiel mit einer Steckerleiste</li><li>Waschmaschine und Geschirrspüler nur voll starten und das Eco-Programm wählen</li><li>mit Deckel kochen und alte Lampen durch LED ersetzen</li></ul>
            <h2>Auch der Tarif zählt</h2>
            <p>Neben dem Verbrauch entscheidet der Preis pro Kilowattstunde. So <a href="/faq/so-einfach-wechseln-sie-ihren-stromanbieter-in-osterreich">wechseln Sie Ihren Stromanbieter</a>. Warum richtiges Lüften auch die Wände schützt, lesen Sie unter <a href="/faq/wie-beuge-ich-schimmelbildung-vor">Schimmel vorbeugen</a>.</p>
            <p>Wenn Ihnen das ganze Haus gehört, sind Dämmung, Fenster und Heizung die größeren Hebel. Einen Überblick gibt unsere Seite über <a href="/technik/leistung/sanierungskonzepte">Sanierungskonzepte</a>.</p>
            HTML,
    ],

    'wie-funktioniert-die-hausordnung' => [
        'stand' => null,
        'excerpt' => 'Die Hausordnung regelt das Zusammenleben: Nachtruhe von 22 bis 6 Uhr, freie Stiegenhäuser und Haustiere nach Vereinbarung. Sie hängt im Eingangsbereich.',
        'answer' => <<<'HTML'
            <p>Die Hausordnung regelt das Zusammenleben im Haus. Sie hängt im Eingangsbereich, oder Sie erhalten sie beim Einzug. Die Regeln können von Haus zu Haus verschieden sein, deshalb gilt immer die Fassung für Ihr Haus.</p>
            <h2>Ruhezeiten</h2>
            <p>Von 22 bis 6 Uhr ist Nachtruhe. Musik, Fernseher und Waschmaschine sollten dann in den Nachbarwohnungen nicht zu hören sein. Kündigen Sie eine Feier oder laute Arbeiten am besten vorher mit einem Aushang an.</p>
            <h2>Stiegenhaus und Gänge</h2>
            <p>Bitte stellen Sie dort nichts ab, auch keine Schuhkästen, Fahrräder oder Kinderwägen. Stiegenhaus und Gänge sind Fluchtwege und müssen im Brandfall frei sein. Für Fahrräder und Kinderwägen nutzen Sie, falls vorhanden, den Abstellraum.</p>
            <h2>Haustiere</h2>
            <p>Haustiere sind nach Vereinbarung erlaubt. Sehen Sie im Mietvertrag nach und fragen Sie uns vor der Anschaffung. Kleintiere, die üblicherweise in Käfig oder Aquarium leben, sind in der Regel kein Problem.</p>
            <h2>Müll und gemeinsame Räume</h2>
            <p>Trennen Sie den Müll und stellen Sie keinen Sperrmüll neben die Tonnen. Die Entsorgung zahlen sonst oft alle über die <a href="/faq/was-gehort-zu-den-betriebskosten">Betriebskosten</a>.</p>
            <h2>Was tun bei Streit?</h2>
            <p>Ein ruhiges Gespräch löst die meisten Fälle. Hilft das nicht, notieren Sie Datum, Uhrzeit und Art der Störung und <a href="/faq/an-wen-kann-ich-mich-bei-weiteren-fragen-wenden">melden Sie sich bei uns</a>.</p>
            <p>Planen Sie Arbeiten in der Wohnung? Dann lesen Sie zuerst, <a href="/faq/ich-mochte-eine-bauliche-veranderung-vornehmen-was-ist-erlaubt">welche baulichen Veränderungen erlaubt sind</a>.</p>
            HTML,
    ],

    'wie-kann-ich-meine-neue-bankverbindung-bekannt-geben' => [
        'stand' => null,
        'excerpt' => 'Schicken Sie uns die neue IBAN schriftlich und unterschrieben. Zahlen Sie per Lastschrift, füllen Sie bitte auch ein neues SEPA-Mandat aus.',
        'answer' => <<<'HTML'
            <p>Teilen Sie uns Ihr neues Konto schriftlich mit, per Post oder als unterschriebenes Schreiben per E-Mail an <a href="mailto:office@bereal-immobilien.at">office@bereal-immobilien.at</a>. Die Unterschrift schützt Sie davor, dass jemand anderer Ihre Kontodaten ändert.</p>
            <h2>Das muss im Schreiben stehen</h2>
            <ul><li>Ihr Name, die Adresse und die Türnummer</li><li>die neue IBAN und wem das Konto gehört</li><li>ab wann das neue Konto gilt</li><li>Ihre Unterschrift</li></ul>
            <h2>Sie zahlen per Lastschrift</h2>
            <p>Für das neue Konto brauchen wir ein neues <a href="/verwaltung/service?tab=sepa-mandat">SEPA-Mandat</a>. Lassen Sie das alte Konto offen, bis die erste Abbuchung vom neuen erfolgt ist. Kommt eine Lastschrift zurück, können Bankspesen anfallen.</p>
            <h2>Sie zahlen per Dauerauftrag</h2>
            <p>Dann müssen Sie vor allem den Dauerauftrag bei der neuen Bank einrichten. Ihre IBAN hilft uns trotzdem, zum Beispiel wenn wir ein Guthaben aus der <a href="/faq/wann-erhalte-ich-meine-betriebskostenabrechnung">Betriebskostenabrechnung</a> überweisen.</p>
            <h2>Vorsicht vor Betrug</h2>
            <p>Bekommen Sie eine E-Mail, laut der sich <em>unser</em> Konto geändert hat, überweisen Sie bitte nichts. Rufen Sie uns zuerst unter <a href="tel:+4315353619">+43 1 535 36 19</a> an.</p>
            <p>Sie möchten erstmals auf Bankeinzug umstellen? So <a href="/faq/wie-richte-ich-eine-einzugsermachtigung-fur-mietzahlungen-ein">richten Sie die Einzugsermächtigung ein</a>.</p>
            HTML,
    ],

    'wie-kann-ich-meine-wohnung-kundigen' => [
        'stand' => null,
        'excerpt' => 'Schriftlich und mit Unterschrift, eine E-Mail reicht nicht. Die Frist steht im Mietvertrag, bei befristeten Verträgen beträgt sie meist drei Monate.',
        'answer' => <<<'HTML'
            <p>Eine Kündigung ist nur schriftlich und mit Ihrer Unterschrift wirksam. Eine einfache E-Mail genügt nicht. Schicken Sie den Brief am besten eingeschrieben mit Rückschein. Er muss vor Beginn der Kündigungsfrist angekommen sein, das Datum der Absendung zählt nicht.</p>
            <h2>Welche Frist gilt?</h2>
            <ul><li><strong>Unbefristeter Vertrag:</strong> Es gilt die Frist aus dem Vertrag, bei uns sind es in der Regel drei Monate. Steht dort nichts, ist es meist ein Monat zum Monatsletzten.</li><li><strong>Befristeter Vertrag im Anwendungsbereich des MRG:</strong> Sie können nach Ablauf eines Jahres kündigen, mit drei Monaten Frist zum Monatsletzten.</li><li><strong>Befristeter Vertrag außerhalb des MRG:</strong> Er läuft in der Regel bis zum vereinbarten Ende.</li></ul>
            <p>Ein Beispiel für drei Monate: Soll das Mietverhältnis am 31. Dezember enden, muss die Kündigung spätestens am 30. September bei uns sein.</p>
            <h2>Das gehört in die Kündigung</h2>
            <ul><li>Name und Adresse mit Türnummer</li><li>das Datum, zu dem Sie kündigen</li><li>die Unterschrift aller Personen, die im Mietvertrag stehen</li><li>eine Telefonnummer für den Übergabetermin und die IBAN für die Kaution</li></ul>
            <h2>Bis zur Übergabe</h2>
            <ul><li>Vereinbaren Sie rechtzeitig einen Übergabetermin mit uns.</li><li>Räumen Sie Wohnung und Keller ganz aus und übergeben Sie besenrein.</li><li>Halten Sie alle Schlüssel bereit. Fehlt einer, lesen Sie <a href="/faq/was-tun-bei-schlusselverlust">Was tun bei Schlüsselverlust?</a></li><li>Bei der Übergabe wird der Zustand der Wohnung in einem Protokoll festgehalten.</li></ul>
            <h2>Auch daran denken</h2>
            <p>Melden Sie <a href="/faq/wie-melde-ich-meinen-neuen-wohnsitz-an">Ihren neuen Wohnsitz</a> an und klären Sie, was mit <a href="/faq/wie-kann-ich-strom-und-gas-fur-meine-wohnung-anmelden">Strom und Gas</a> geschieht. Haben Sie umgebaut, prüfen Sie, <a href="/faq/ich-mochte-eine-bauliche-veranderung-vornehmen-was-ist-erlaubt">ob Sie den alten Zustand wiederherstellen müssen</a>.</p>
            HTML,
    ],

    'wie-kann-ich-strom-und-gas-fur-meine-wohnung-anmelden' => [
        'stand' => null,
        'excerpt' => 'Bei Wohnungen in unserer Verwaltung übernehmen wir die An- und Abmeldung. Notieren Sie bei der Übergabe die Zählerstände und wählen Sie Ihren Tarif.',
        'answer' => <<<'HTML'
            <p>Verwalten wir Ihre Wohnung, übernehmen wir die An-, Ab- und Ummeldung von Strom, Gas und Fernwärme für Sie. <mark>[Bitte bestätigen: Gilt das für alle Wohnungen, und wer wählt den Lieferanten?]</mark> Das Formular dazu finden Sie bei unserem <a href="/verwaltung/service?tab=energieversorgung">Service zur Energieversorgung</a>.</p>
            <h2>Zwei Verträge, zwei Firmen</h2>
            <ul><li><strong>Netzbetreiber:</strong> Er ist für Leitungen und Zähler zuständig. In Wien sind das die Wiener Netze. Den Netzbetreiber können Sie nicht wählen.</li><li><strong>Lieferant:</strong> Von ihm kaufen Sie Strom oder Gas. Ihn können Sie frei wählen.</li></ul>
            <p>Beide Verträge müssen beim Einzug bestehen, damit Sie beliefert werden.</p>
            <h2>Checkliste für den Einzug</h2>
            <ul><li>Zählerstand und Zählernummer bei der Übergabe ablesen und fotografieren</li><li>die Zählpunktnummer notieren, sie steht auf der Strom- oder Gasrechnung</li><li>Lieferant und Tarif rechtzeitig vor dem Einzug auswählen</li><li>die erste Teilzahlung prüfen: Passt sie zu Ihrem Haushalt?</li></ul>
            <h2>Checkliste für den Auszug</h2>
            <ul><li>Zählerstand am Tag der Übergabe ablesen</li><li>Lieferant und Netzbetreiber rechtzeitig verständigen. Der Liefervertrag hat meist zwei Wochen Kündigungsfrist, der Netzvertrag meist einen Monat zum Monatsende.</li><li>die neue Adresse für die Schlussrechnung angeben</li></ul>
            <h2>Miet- oder Eigentumswohnung: Gibt es einen Unterschied?</h2>
            <p>Bei der Anmeldung nicht. Vertragspartner ist üblicherweise, wer in der Wohnung wohnt und die Energie verbraucht. Steht eine Wohnung leer, ist der Eigentümer für die Verträge zuständig.</p>
            <h2>Welcher Tarif passt?</h2>
            <p>Einen unabhängigen Vergleich bietet der <a href="https://www.e-control.at/unsere-services/tarifkalkulator">Tarifkalkulator der E-Control</a>. Auch später können Sie umsteigen, siehe <a href="/faq/so-einfach-wechseln-sie-ihren-stromanbieter-in-osterreich">Stromanbieter wechseln</a>. Nach dem Einzug nicht vergessen: <a href="/faq/wie-melde-ich-meinen-neuen-wohnsitz-an">den Wohnsitz anmelden</a>.</p>
            HTML,
    ],

    'wie-beuge-ich-schimmelbildung-vor' => [
        'stand' => null,
        'excerpt' => 'Schimmel braucht Feuchtigkeit. Lüften Sie mehrmals täglich kurz und kräftig, heizen Sie alle Räume und halten Sie die Luftfeuchtigkeit unter 55 Prozent.',
        'answer' => <<<'HTML'
            <p>Schimmel wächst dort, wo es dauerhaft feucht ist, meist an kalten Außenwänden, in Ecken und hinter Möbeln. Mit trockener Luft und warmen Wänden beugen Sie vor.</p>
            <h2>Feuchtigkeit hinauslüften</h2>
            <ul><li>Öffnen Sie die Fenster mehrmals täglich für einige Minuten ganz, am besten gegenüberliegende.</li><li>Lüften Sie nach dem Duschen und Kochen sofort und halten Sie die Türe zu den anderen Räumen geschlossen.</li><li>Lassen Sie Fenster nicht dauerhaft gekippt. Die Wand rundherum kühlt aus und wird feucht.</li><li>Trocknen Sie Wäsche möglichst nicht in der Wohnung. Auch viele Zimmerpflanzen geben Feuchtigkeit ab.</li></ul>
            <h2>Wände warm halten</h2>
            <ul><li>Heizen Sie auch Räume, die Sie selten benutzen.</li><li>Stellen Sie große Möbel mit etwas Abstand zur Außenwand auf.</li></ul>
            <h2>Luftfeuchtigkeit messen</h2>
            <p>Ein einfaches Hygrometer kostet wenig. Zeigt es im Winter regelmäßig mehr als 55 Prozent, sollten Sie öfter lüften.</p>
            <h2>Fugen im Bad prüfen</h2>
            <p>Silikon- und Acrylfugen halten nicht ewig. Sind sie rissig, dringt Wasser in die Wand. Erneuern Sie schadhafte Fugen rechtzeitig.</p>
            <h2>Es schimmelt bereits: Was tun?</h2>
            <p>Machen Sie Fotos und <a href="/faq/wer-ist-mein-ansprechpartner-bei-schaden-oder-reparaturen">melden Sie den Schaden gleich schriftlich</a>, bevor Sie etwas überstreichen. Oberflächlichen Schimmel müssen Mieter in der Regel selbst entfernen. Sitzt er im Mauerwerk oder ist eine undichte Leitung schuld, ist meist der Vermieter zuständig. Deshalb kommt zuerst die Suche nach der Ursache.</p>
            <p>Richtig lüften und Energie sparen passt gut zusammen: <a href="/faq/welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung">Tipps zum Energiesparen</a>.</p>
            HTML,
    ],

    'was-tun-bei-schlusselverlust' => [
        'stand' => null,
        'excerpt' => 'Melden Sie den Verlust sofort. Gehört der Schlüssel zu einer Schließanlage, müssen eventuell mehrere Zylinder getauscht werden.',
        'answer' => <<<'HTML'
            <p>Melden Sie uns den Verlust bitte sofort unter <a href="tel:+4315353619">+43 1 535 36 19</a>, auch wenn Sie noch suchen. Je früher wir davon wissen, desto besser lässt sich ein Missbrauch verhindern.</p>
            <h2>Was wir von Ihnen wissen müssen</h2>
            <ul><li>welcher Schlüssel fehlt: Haustor, Wohnung, Keller oder Postkasten</li><li>wann und wo Sie ihn verloren haben</li><li>ob ein Hinweis auf Ihre Adresse dabei war</li><li>ob er gestohlen wurde. In diesem Fall zeigen Sie den Diebstahl bei der Polizei an.</li></ul>
            <h2>Muss das Schloss getauscht werden?</h2>
            <p>Das hängt vom Schlüssel ab. Passt er nur zu Ihrer Wohnung, genügt meist ein neuer Zylinder. Gehört er zu einer Schließanlage für das ganze Haus, können mehrere Zylinder betroffen sein. Lassen Sie bei einer Schließanlage nichts auf eigene Faust nachmachen oder tauschen, sondern sprechen Sie zuerst mit uns.</p>
            <h2>Wer trägt die Kosten?</h2>
            <p>In der Regel, wer den Schlüssel verloren hat. Der Vermieter kann die Kosten für neue Schlüssel oder ein neues Schloss verlangen. Anders kann es sein, wenn der verlorene Schlüssel nachweislich nicht missbraucht werden kann.</p>
            <p>Fragen Sie bei Ihrer Haushalts- oder Haftpflichtversicherung nach. Manche Verträge decken den Verlust fremder Schlüssel ab.</p>
            <h2>Ausgesperrt?</h2>
            <p>Fragen Sie einen Aufsperrdienst schon am Telefon nach dem Gesamtpreis. Eine versperrte Türe ist kein Notfall, solange niemand in Gefahr ist. Mehr dazu unter <a href="/faq/was-zahlt-als-notfall">Was zählt als Notfall?</a></p>
            <p>Beim Auszug müssen Sie alle Schlüssel zurückgeben, auch nachgemachte. Was dabei noch zu beachten ist, steht unter <a href="/faq/wie-kann-ich-meine-wohnung-kundigen">Wohnung kündigen</a>.</p>
            HTML,
    ],

    'wie-ist-der-aktuelle-stand-bei-der-diskussion-um-wertsicherungsklauseln-in-mietvertragen' => [
        'stand' => '2026-12-27',
        'excerpt' => 'Seit 1. Jänner 2026 regelt ein eigenes Gesetz, wann und wie stark Wohnungsmieten steigen dürfen und wie weit Rückforderungen zurückreichen.',
        'answer' => <<<'HTML'
            <p>Die angekündigte gesetzliche Regelung ist da: Seit 1. Jänner 2026 gilt das Mieten-Wertsicherungsgesetz (MieWeG). Es begrenzt, wann und wie stark Wohnungsmieten steigen dürfen, auch in bestehenden Verträgen. Zugleich regelt es, wie weit Rückforderungen zurückreichen.</p>
            <h2>Für welche Verträge gilt das Gesetz?</h2>
            <p>Für Haupt- und Untermietverträge über Wohnungen, auf die das Mietrechtsgesetz (MRG) ganz oder teilweise anwendbar ist. Geschäftsräume sind von der Begrenzung nicht erfasst. Dasselbe gilt für Mietverhältnisse, die ganz aus dem MRG fallen, zum Beispiel in vielen Ein- und Zweifamilienhäusern.</p>
            <h2>Wann und wie stark darf die Miete steigen?</h2>
            <ul><li><strong>Einmal im Jahr:</strong> Eine Erhöhung ist nur zum 1. April möglich, frühestens im Jahr nach dem Vertragsabschluss.</li><li><strong>Halbe Inflation über drei Prozent:</strong> Maßgeblich ist die durchschnittliche Inflation des Vorjahres. Was über drei Prozent liegt, zählt nur zur Hälfte. Aus 4 Prozent Inflation werden also höchstens 3,5 Prozent Erhöhung.</li><li><strong>Erste Erhöhung anteilig:</strong> Es zählen nur die vollen Monate, die im Vorjahr seit dem Vertragsabschluss vergangen sind.</li><li><strong>Zusätzliche Grenze:</strong> Ist die Miethöhe gesetzlich beschränkt, etwa durch den Richtwert, war zum 1. April 2026 höchstens 1 Prozent erlaubt. Zum 1. April 2027 sind es höchstens 2 Prozent.</li></ul>
            <p>Eine Erhöhung setzt weiterhin voraus, dass der Vertrag eine wirksame Wertsicherungsklausel enthält. Ist im Vertrag weniger vereinbart, bleibt es dabei.</p>
            <h2>Was gilt für alte Klauseln und Rückforderungen?</h2>
            <p>Ist eine Klausel in einem Vertrag aus der Zeit vor 2026 unwirksam, können Mieter grundsätzlich Zahlungen aus höchstens fünf Jahren zurückfordern. Der Anspruch verjährt drei Jahre, nachdem sie von der Unwirksamkeit und dem Anspruch erfahren haben. Ausgenommen sind unter anderem Forderungen, die schon vor 2026 bei Gericht waren, und Klauseln, die nach EU-Recht missbräuchlich sind.</p>
            <h2>Was hat der Oberste Gerichtshof entschieden?</h2>
            <p>Auslöser der Diskussion waren Urteile in Verbandsverfahren. Sie beanstandeten unter anderem Klauseln, die eine Erhöhung in den ersten zwei Monaten nicht ausschlossen. Im Juli 2025 entschied der OGH in einem Einzelfall zugunsten der Vermieterseite: Diese Zwei-Monats-Regel des Konsumentenschutzgesetzes erfasst länger laufende Mietverträge nicht (10 Ob 15/25s). Andere Mängel einer Klausel können weiterhin eine Rolle spielen.</p>
            <h2>Neu: längere Mindestbefristung</h2>
            <p>Seit 2026 müssen neue befristete Wohnungsmietverträge im Anwendungsbereich des MRG mindestens fünf Jahre dauern, wenn der Vermieter Unternehmer ist. Für private Vermieter bleibt es bei drei Jahren.</p>
            <h2>Was Sie jetzt tun können</h2>
            <ul><li><strong>Als Vermieter:</strong> Lassen Sie bestehende Klauseln und die nächste Erhöhung prüfen. Neue Verträge sollten auf das MieWeG abgestimmt sein.</li><li><strong>Als Mieter:</strong> Vergleichen Sie die Erhöhung mit der Klausel und dem Stichtag im Vertrag und fragen Sie nach, wenn etwas unklar ist.</li></ul>
            <p>Dieser Überblick ersetzt keine Rechtsberatung, denn jeder Vertrag ist einzeln zu prüfen. Den Gesetzestext finden Sie im <a href="https://www.ris.bka.gv.at/eli/bgbl/I/2025/114">Rechtsinformationssystem des Bundes</a>. Eigentümer unterstützen wir im Rahmen der <a href="/verwaltung/leistung/hauseigentum-zinshaus">Zinshausverwaltung</a>. Neben der Miete ändern sich auch die <a href="/faq/was-gehort-zu-den-betriebskosten">Betriebskosten</a>, für sie gelten eigene Regeln.</p>
            HTML,
    ],

    'so-einfach-wechseln-sie-ihren-stromanbieter-in-osterreich' => [
        'stand' => null,
        'excerpt' => 'Tarife vergleichen, online abschließen, fertig: Der neue Anbieter kündigt den alten Vertrag. Der Wechsel dauert höchstens drei Wochen und kostet nichts.',
        'answer' => <<<'HTML'
            <p>Sie vergleichen die Tarife, schließen online ab, und der neue Anbieter erledigt den Rest. Der Wechsel darf höchstens drei Wochen dauern und kostet nichts. Ihre Wohnung wird dabei durchgehend mit Strom versorgt.</p>
            <h2>In drei Schritten zum neuen Anbieter</h2>
            <h3>1. Verbrauch und Vertrag prüfen</h3>
            <p>Auf der letzten Jahresabrechnung finden Sie den Verbrauch in Kilowattstunden, die Zählpunktnummer und den aktuellen Tarif. Sehen Sie nach, ob Sie noch gebunden sind. Haushalte können meist mit zwei Wochen Frist kündigen, bei Verträgen mit Bindung erstmals zum Ende des ersten Vertragsjahres.</p>
            <h3>2. Tarife vergleichen</h3>
            <p>Der <a href="https://www.e-control.at/unsere-services/tarifkalkulator">Tarifkalkulator der E-Control</a> ist unabhängig und kostenlos. Sie brauchen dafür nur Postleitzahl und Jahresverbrauch. Achten Sie auf:</p>
            <ul><li>den Preis ohne Neukundenbonus, denn der gilt meist nur im ersten Jahr</li><li>die Preisgarantie und ihre Dauer</li><li>fixe oder schwankende Preise</li><li>Bindung und Kündigungsfrist</li></ul>
            <h3>3. Online abschließen</h3>
            <p>Mit Ihrer Vollmacht kündigt der neue Anbieter den alten Vertrag. Kündigen Sie nicht selbst, damit sich die Termine nicht überschneiden.</p>
            <h2>Was sich nicht ändert</h2>
            <p>Zähler, Leitungen und Netzbetreiber bleiben gleich, in Wien sind das die Wiener Netze. Die Netzkosten hängen nicht vom Anbieter ab. Sparen können Sie daher nur beim Energiepreis.</p>
            <h2>Wann lohnt sich der Wechsel?</h2>
            <p>Vergleichen Sie einmal im Jahr, vor allem wenn der Neukundenbonus ausläuft oder der Anbieter eine Preiserhöhung ankündigt. Im zweiten Jahr kann derselbe Tarif deutlich teurer sein.</p>
            <h2>Dürfen Mieter den Anbieter wählen?</h2>
            <p>Ja, wenn der Stromvertrag auf Ihren Namen läuft. Die Zustimmung des Vermieters brauchen Sie nicht. Nur der Strom für Stiegenhaus und Aufzug läuft über das Haus, siehe <a href="/faq/was-gehort-zu-den-betriebskosten">Betriebskosten</a>.</p>
            <p>Sie ziehen gerade erst ein? Dann lesen Sie zuerst <a href="/faq/wie-kann-ich-strom-und-gas-fur-meine-wohnung-anmelden">Strom und Gas anmelden</a>. Wie Sie zusätzlich den Verbrauch senken, zeigen unsere <a href="/faq/welche-tipps-gibt-es-zum-energiesparen-in-der-wohnung">Tipps zum Energiesparen</a>.</p>
            HTML,
    ],

    'kurzzeitvermietung-in-der-eu-was-die-neuen-regeln-fur-sie-jetzt-bedeuten' => [
        'stand' => '2026-12-27',
        'excerpt' => 'Seit Mai 2026 gilt die EU-Verordnung. In Wien brauchen Unterkünfte auf Online-Plattformen ab 1. Jänner 2027 eine eigene Registrierungsnummer.',
        'answer' => <<<'HTML'
            <p>Die EU-Verordnung über die kurzfristige Vermietung gilt seit 20. Mai 2026. Wien hat dazu ein eigenes Gesetz beschlossen: Ab 1. Jänner 2027 braucht jede Unterkunft, die auf Plattformen wie Airbnb oder Booking kurzfristig vermietet wird, eine Registrierungsnummer.</p>
            <h2>Die wichtigsten Termine in Wien</h2>
            <ul><li><strong>1. Jänner 2027:</strong> Die Registrierungspflicht beginnt.</li><li><strong>1. April 2027:</strong> Bis dahin müssen Unterkünfte registriert sein, die zu Jahresbeginn schon angeboten wurden. Auch die Nummer muss bis dahin im Inserat stehen.</li></ul>
            <h2>Wer muss sich registrieren?</h2>
            <p>Alle, die in Wien eine möblierte Unterkunft gegen Entgelt kurzfristig über eine Online-Plattform vermieten. Es spielt keine Rolle, ob Sie gewerblich oder privat, regelmäßig oder nur gelegentlich vermieten. Jede Wohnung wird einzeln registriert.</p>
            <h2>So läuft die Registrierung ab</h2>
            <p>Die Registrierung erfolgt online bei der Stadt Wien. Sie geben unter anderem die genaue Adresse, die Art der Unterkunft, die Zahl der Schlafplätze und Ihre persönlichen Daten an. Auch die baurechtliche Grundlage für die Vermietung wird abgefragt. Die Nummer erhalten Sie sofort nach der Eingabe. Die Behörde kann später Nachweise verlangen.</p>
            <h2>Die Nummer allein reicht nicht</h2>
            <p>Die Registrierung ersetzt keine Bewilligung. Nach der Wiener Bauordnung gilt:</p>
            <ul><li><strong>Bis 90 Tage im Kalenderjahr:</strong> Sie dürfen Ihre eigene Wohnung ohne Ausnahmebewilligung vermieten, wenn Sie Ihren Wohnsitz dort nicht dauerhaft aufgeben und keine weitere Wohnung in Wien so vermieten.</li><li><strong>Darüber hinaus:</strong> Außerhalb von Wohnzonen brauchen Sie eine Ausnahmebewilligung, die für höchstens fünf Jahre erteilt wird.</li><li><strong>In Wohnzonen:</strong> Dort ist eine solche Bewilligung ausgeschlossen.</li></ul>
            <h2>Weitere Pflichten</h2>
            <ul><li><strong>Ortstaxe:</strong> Sie beträgt derzeit 5 Prozent des Entgelts für die Nächtigung, ab 1. Juli 2027 sind es 8 Prozent.</li><li><strong>Zustimmung:</strong> Mieter brauchen in der Regel die Erlaubnis des Vermieters. Im Wohnungseigentum kann die Zustimmung der Miteigentümer nötig sein.</li></ul>
            <h2>Welche Strafen drohen?</h2>
            <p>Bei Verstößen gegen das Registrierungsgesetz sind bis zu 50.000 Euro möglich, im Wiederholungsfall mindestens 2.000 Euro. Plattformen müssen Inserate ohne gültige Nummer entfernen.</p>
            <h2>Und außerhalb von Wien?</h2>
            <p>Jedes Bundesland entscheidet selbst über ein Registrierungsverfahren. Fragen Sie bei Ihrer Gemeinde oder dem Land nach.</p>
            <p>Mehr dazu bei der <a href="https://www.wien.gv.at/wirtschaft/privat-vermieten-touristische-zwecke">Stadt Wien</a>. Für viele Eigentümer ist die längerfristige Vermietung der einfachere Weg. Dabei unterstützen wir Sie mit der <a href="/verwaltung/leistung/verwaltung-einzelner-wohnungen-oder-wohnungseigentumspakete">Verwaltung einzelner Wohnungen</a>. Welche Regeln dann für Mieterhöhungen gelten, steht unter <a href="/faq/wie-ist-der-aktuelle-stand-bei-der-diskussion-um-wertsicherungsklauseln-in-mietvertragen">Wertsicherung in Mietverträgen</a>.</p>
            HTML,
    ],

    'wie-finde-ich-die-passende-hausverwaltung-fur-meine-immobilie' => [
        'stand' => null,
        'excerpt' => 'Achten Sie auf Erfahrung mit Ihrer Art von Immobilie, eine feste Ansprechperson, ein klares Honorar und eine nachvollziehbare Abrechnung.',
        'answer' => <<<'HTML'
            <p>Eine gute Hausverwaltung kennt Ihre Art von Immobilie, ist erreichbar und legt offen, was sie kostet. Holen Sie zwei bis drei Angebote ein und vergleichen Sie nicht nur den Preis, sondern auch die enthaltenen Leistungen.</p>
            <h2>Welche Verwaltung brauchen Sie?</h2>
            <ul><li><strong>Zinshaus:</strong> Hier zählt Erfahrung im Mietrecht, von der Mietzinsbildung bis zur Betriebskostenabrechnung. Mehr zur <a href="/verwaltung/leistung/hauseigentum-zinshaus">Verwaltung von Zinshäusern</a>.</li><li><strong>Wohnungseigentum:</strong> Wichtig sind gut geführte Eigentümerversammlungen, eine ausreichende Rücklage und vorausschauende Planung. Mehr zum <a href="/verwaltung/leistung/wohnungseigentum">Wohnungseigentum</a>.</li><li><strong>Einzelne vermietete Wohnung:</strong> Fragen Sie, ob auch Mietersuche und Übergabe dazugehören. Mehr zur <a href="/verwaltung/leistung/verwaltung-einzelner-wohnungen-oder-wohnungseigentumspakete">Verwaltung einzelner Wohnungen</a>.</li></ul>
            <h2>Fragen für das Erstgespräch</h2>
            <ul><li>Wer ist meine Ansprechperson, und wer vertritt sie?</li><li>Wie viele Häuser betreut diese Person?</li><li>Was ist im Honorar enthalten, und was wird extra verrechnet?</li><li>Wie werden Reparaturen vergeben, und ab welchem Betrag gibt es mehrere Angebote?</li><li>Wie oft wird das Haus begangen?</li><li>Wie erhalte ich Abrechnungen und Belege?</li></ul>
            <h2>Woran Sie Probleme erkennen</h2>
            <p>Vorsicht bei auffallend niedrigen Pauschalen mit vielen Zusatzkosten, bei ausweichenden Antworten zu Provisionen und bei Verträgen, aus denen Sie nur schwer herauskommen.</p>
            <h2>Wie läuft ein Wechsel ab?</h2>
            <p>Im Wohnungseigentum braucht es einen Beschluss der Eigentümer. Die Kündigung ist meist mit drei Monaten Frist zum Ende der Abrechnungsperiode möglich. Als Alleineigentümer richten Sie sich nach Ihrem Verwaltungsvertrag. Danach übergibt die bisherige Verwaltung Unterlagen, Konten und Abrechnungen. Beim <a href="/verwaltung/service?tab=hausverwaltung-wechseln">Wechsel zu be real</a> begleiten wir Sie durch alle Schritte.</p>
            <p>Sie möchten uns kennenlernen? So <a href="/faq/an-wen-kann-ich-mich-bei-weiteren-fragen-wenden">erreichen Sie uns</a>.</p>
            HTML,
    ],

];
