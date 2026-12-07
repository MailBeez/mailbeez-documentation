---
title: "Anmeldung"
slug: signup-confirmation
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

Teste die Newsletter-Anmeldung mit einer Adresse, deren Postfach du öffnen kannst. Trage deine eigene Testadresse ins Formular ein. Öffne die E-Mail, die daraufhin ankommt, und folge dem Bestätigungslink. MailBeez kann für Interessenten und Personen mit Kundenkonto unterschiedliche Nachrichten verwenden. Teste den Weg, den deine Leser nehmen.

1. Öffne **Kontakte → Anmeldung** und beginne beim **Anmeldeformular**.
2. Wähle unter **DOI-E-Mail** den Pfad **Interessenten** oder **Kunden**. Prüfe die Nachricht mit dem Bestätigungslink. DOI steht für Double-Opt-in.
3. Folge dem Link aus einer Test-E-Mail zur **DOI-Bestätigungsseite**. Versendest du zusätzlich eine Bestätigung oder einen Gutschein, prüfe den letzten Schritt für denselben Anmeldetyp.
4. Teste den zweiten Pfad, wenn dein Shop beide Anmeldetypen unterstützt. Der **DOI Quick Guide** auf der Seite erklärt den Ablauf.

## Anmeldeformular

Binde das Newsletter-Formular dort ein, wo sich Besucher anmelden möchten, etwa im Fußbereich oder auf einer eigenen Newsletter-Seite.
Dein Shop braucht dafür die Formularintegration (Profi-Modul) und muss Newsletter-Abonnenten verwalten können.

Schreibe ans Formular, welche E-Mails du verschickst und wie oft. Für eine Rösterei passt zum Beispiel „Einmal im Monat stellen wir dir unsere neuen Kaffees vor.“

1. Öffne **Kontakte → Anmeldung** und suche im Ablauf das **Anmeldeformular**.
2. Wähle im Menü des Anmeldeauslösers **Integrationscode**.
3. Kopiere unter **Site Signup Integration** das JavaScript für deinen Shop. Füge es auf der Shopseite ein, auf der das Formular erscheinen soll.
4. Melde dich mit einer Testadresse an und folge dem Bestätigungslink. Probiere das für Interessenten und für Kunden aus, wenn dein Shop beide Anmeldewege nutzt.

Das JavaScript lädt asynchron. Standardmäßig erscheint eine schwebende Schaltfläche, die das responsive Anmeldeformular öffnet. Nach dem ersten Öffnen bleibt die Schaltfläche sichtbar und wird dezenter dargestellt. Interessenten können sich ohne Kundenkonto anmelden. Bestehende Kunden können im selben Formular in den Newsletter-Versand einwilligen.

### Integrationscode im Shop einfügen

- **Gambio** — Füge den Code unter **Shopeinstellungen → SEO → Trackingcode → Tracking-Code (Body)** ein. Leere danach den Seiten-Cache.
- **modified eCommerce** — Lege die Datei `includes/extra/application_bottom/20_sitebeez.php` an und füge den Integrationscode wie kopiert außerhalb von PHP-Tags ein.
- **Andere Websites** — Füge den Integrationscode in die Seitenvorlage ein oder binde ihn über einen Tag-Manager ein. Wähle die Seiten, auf denen die Schaltfläche erscheinen soll.

### Eigene Schaltfläche verwenden

Ändere im kopierten Skript den Wert von `w` von `"button_float"` zu `"custom_code"`. Ergänze das Attribut `data-sitebeez-trigger` an der Schaltfläche, die das Formular öffnen soll.

[codesh lang="html" title="Eigene Anmeldeschaltfläche" wrap="true"]
<button type="button" data-sitebeez-trigger="custom_code">Newsletter abonnieren</button>
[/codesh]

### Schwebende Schaltfläche gestalten

Füge das CSS in dein Shop-Theme ein. Öffne in Gambio **Darstellung → Template Einstellungen → Style Edit**. Wähle **Theme bearbeiten** und öffne im erweiterten Menü **SCSS/CSS bearbeiten**.

Dieses Beispiel platziert die Schaltfläche links unten und legt die Farben vor und nach dem ersten Öffnen des Formulars fest.

[codesh lang="css" title="Schwebende Anmeldeschaltfläche" wrap="true"]
div.stbz_container {
    left: 100px !important;
    right: auto !important;
    bottom: 100px !important;
}

.stbz_button {
    background-color: #b31b1b !important;
}

.stbz_button.stbz_displayed {
    background-color: #555 !important;
}
[/codesh]

## Anmeldeformular direkt verlinken

Verwende die vollständige HTTPS-Adresse der Datei `mailhive.php` in deinem Shop, einschließlich eines etwaigen Unterverzeichnisses. Mit `email` kannst du eine Adresse vorbelegen. Mit `topics` kannst du die IDs vorhandener Themen durch Kommas getrennt übergeben.

[codesh lang="text" title="Direkte Anmeldelinks" wrap="true"]
https://shop.example/mailhive.php?m=mb_newsletter&ma=signup
https://shop.example/mailhive.php?m=mb_newsletter&ma=signup&email=reader%40example.com
https://shop.example/mailhive.php?m=mb_newsletter&ma=signup&topics=3,9
[/codesh]

Die IDs findest du unter **Kontakte → Themen**. Nach erfolgreicher Anmeldung kannst du die Empfänger nach dem zugeordneten Thema segmentieren, um ihnen zum Beispiel die auf der Anmeldeseite versprochenen Inhalte zu schicken. Die Anmeldung läuft weiterhin über Double-Opt-in.

## Anmeldeseite und Übersetzungen anpassen

Mit Dateizugriff auf das Newsletter-Modul kannst du die Smarty-Vorlage überschreiben. In der GambioCloud steht diese Möglichkeit nicht zur Verfügung.

1. Kopiere in `ext/mailhive/mailbeez/mb_newsletter/views/signup/templates/` die Datei `default_signup.tpl.html` nach `signup.tpl.html` und bearbeite die Kopie.
2. Kopiere für eigene Texte die Sprachdatei aus `views/signup/languages/` im Modul, zum Beispiel `german.conf` nach `german.myconf`. Bearbeite die Kopie.
3. Ändere in `signup.tpl.html` die Zeile zum Laden der Sprachdatei in `{config_load file="$language.myconf" section="signup"}`. Lege für jede Sprache, die diese Vorlage verwendet, eine passende `.myconf`-Datei an und prüfe die Texte im Formular.

## Anleitung

[Newsletter-Anmeldeformular anbinden](/tutorials/erstellen-eines-newsletter-anmeldeformulars)
