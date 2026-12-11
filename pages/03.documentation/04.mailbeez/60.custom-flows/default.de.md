---
title: "Eigene Flows"
module_subtitle: "Eine Automatisierung mit eigenen Startregeln und E-Mail-Schritten erstellen"
slug: eigene-flows
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

Mit einem eigenen Flow legst du Zielgruppe, Auslöser und Ablauf selbst fest. Über Filter wählst du etwa Käufer eines bestimmten Produkts aus und schließt Kunden aus, die das passende Zubehör schon bestellt haben.

[doc-example]
Ein halbes Jahr nach dem Kauf ihrer Espressomaschine braucht eine Kundin vielleicht einen neuen Wasserfilter. Eine Rückgewinnung erreicht sie nicht, weil sie jeden Monat Bohnen bestellt. Ein eigener Flow findet Maschinenkäufer, denen der Filter noch fehlt.
[/doc-example]

<span id="zielgruppe-auswaehlen"></span><span id="e-mail-vorbereiten"></span>

[doc-steps]
[doc-step]
**Zielgruppe anlegen**

Lege unter [Kontakte → Listen und Segmente](/contacts/lists-segments) über **Neue Zielgruppe** eine Zielgruppe aus Kunden mit Newsletter-Abo an. Wähle:

- die Maschine als gekauftes Produkt, letzter Kauf vor etwa sechs Monaten
- Käufer des passenden Filters als ausgeschlossen
- die Bestellstatus, die in deinem Shop als Kauf zählen
[/doc-step]
[doc-step]
**Zwei Kunden prüfen**

Wer die Maschine besitzt und kürzlich Bohnen bestellt hat, sollte erscheinen. Wer den Filter schon gekauft hat, nicht.
[/doc-step]
[doc-step]
**E-Mail schreiben**

Öffne **Kampagnen → Automatisierung → Eigene Flows → Neue Automation** und wähle die Zielgruppe. Bietet die Zielgruppe **Mit MAIA einrichten** an, kannst du dort einen Entwurf beginnen. Nenne im Betreff das Anliegen des Käufers, etwa „Welcher Wasserfilter passt zu deiner Espressomaschine?“, und verlinke direkt den Filter.
[/doc-step]
[doc-step]
**Vor dem Einschalten prüfen**

Prüfe Empfänger, Text und Zeitpunkt. Bekommen dieselben Käufer schon eine Pflege-E-Mail, verlinke den Filter dort. So reicht eine E-Mail für beides.
[/doc-step]
[/doc-steps]

## 30 Tage vor der Feier

Mit dem Geburtstagsfilter kannst du eine E-Mail genau dann auslösen, wenn bis zum nächsten Geburtstag noch 30 Tage bleiben. Dafür braucht MailBeez das Geburtsdatum im Kundenprofil.

[doc-example]
Deine Confiserie fertigt Pralinen für Geburtstagsfeiern auf Bestellung. Einen Monat vor der Feier ist noch Zeit, die Sorten auszusuchen und die Menge mit dir abzustimmen. Verlinke in der E-Mail die Auswahl und nenne den letzten Bestelltermin.
[/doc-example]

1. Erstelle unter **Kontakte → Listen und Segmente** eine Zielgruppe mit der Quelle **Kunden mit Newsletter-Abo**. Trage beim Geburtstagsfilter für Minimum und Maximum jeweils **30 Tage** ein.
2. Wähle diese Zielgruppe unter **Kampagnen → Automatisierung → Eigene Flows → Neue Automation**. Plane den ersten E-Mail-Schritt ohne zusätzliche Wartezeit und die Verarbeitung für jeden Tag.
3. Prüfe die Auswahl mit zwei abonnierten Testkunden. Liegt ein Geburtstag in 30 Tagen und der andere in 31 Tagen, sollte heute nur der erste Testkunde in der Liste stehen.

## Begrüßung nach Thema

Über ein Newsletter-Thema kannst du die Begrüßung auf ein Interesse abstimmen, das der Kunde selbst angegeben hat.

[doc-example]
Eine Gärtnerei bietet bei der Anmeldung das Thema „Balkongemüse“ an. Neue Kunden, die es auswählen, erhalten einen Pflanzkalender und die E-Mail-Adresse des Teams für Fragen zur Aussaat.
[/doc-example]

1. Erstelle eine Liste von Kunden mit Newsletter-Abo, gefiltert nach dem Thema und begrenzt auf Konten aus den ersten Tagen nach der Registrierung.
2. Wähle die Liste für einen eigenen Flow mit einer E-Mail.
3. Prüfe mit zwei neuen Konten mit unterschiedlichen Themen. Nur das Konto mit „Balkongemüse“ sollte erscheinen.

Begrüßt dein Willkommens-Flow bereits alle neuen Kunden, verschicke den Pflanzkalender als Folgemail.

## Pflege nach dem Versand

Kombiniere das gekaufte Produkt mit dem Bestellstatus, wenn du eine Anleitung zu einem bestimmten Artikel verschicken möchtest.

[doc-example]
Dein Shop verkauft gusseiserne Pfannen. Die Versandbestätigung kündigt das Paket an. In einer eigenen E-Mail erklärst du, wie Käufer die Pfanne vor dem ersten Kochen einbrennen.
[/doc-example]

1. Wähle Kunden mit Newsletter-Abo, das Pfannenmodell und deinen Status für versendete Ware.
2. Plane vor dem Versand der Anleitung Zeit für die Lieferung ein.
3. Prüfe mit drei Testbestellungen: eine versendete Pfanne, eine noch offene Pfannenbestellung und eine versendete Bestellung mit nur einem Pfannenwender. Nur die erste sollte erscheinen.

## Beispiele zum Ausprobieren

Für Nachbestellungen und Ersatzteile zählt, was jemand gekauft hat. Für eine Erinnerung an einen offenen Warenkorb wählst du **Verlassene Warenkörbe** als Quelle und legst fest, welcher Artikel noch im Warenkorb liegen soll.

[doc-grid columns="2"]
[doc-link-card href="/de/tutorials-und-rezepte/e-mails-nach-dem-kauf#bohnen-nachbestellen" title="Bohnen nachbestellen" description="Lege fest, wie lange nach dem Bohnenkauf die Erinnerung verschickt wird." new-tab="false" /]
[doc-link-card href="/de/tutorials-und-rezepte/e-mails-nach-dem-kauf#wasserfilter-wechseln" title="Wasserfilter wechseln" description="Erreiche Käufer eines bestimmten Modells, wenn der Filterwechsel ansteht." new-tab="false" /]
[doc-link-card href="/de/tutorials-und-rezepte/e-mails-nach-dem-kauf#passendes-zubehoer" title="Passendes Zubehör" description="Empfiehl Käufern eines Handfilters eine passende Waage, wenn sie diese noch nicht bei dir bestellt haben." new-tab="false" /]
[doc-link-card href="/de/tutorials-und-rezepte/e-mails-nach-dem-kauf#die-erste-tasse" title="Ein Kaffeekurs per E-Mail" description="Begleite Käufer von der ersten Tasse bis zum passenden Mahlgrad." new-tab="false" /]
[doc-link-card href="/de/tutorials-und-rezepte/e-mails-nach-dem-kauf#muehle-pflegen" title="Mühle pflegen" description="Schicke die Reinigungsanleitung, wenn sie im Alltag gebraucht wird." new-tab="false" /]
[doc-link-card href="/de/tutorials-und-rezepte/warenkorberinnerungen-nach-produkt" title="Warenkorberinnerungen nach Produkt" description="Sende je nach Warenkorbinhalt eine Übersicht passender Maschinen oder das Geschmacksprofil der Bohnen." new-tab="false" /]
[/doc-grid]

Sollen alle die E-Mail am selben Tag erhalten, etwa zur ersten Röstung eines Saisonkaffees, [plane einen Newsletter](/tutorials-und-rezepte/newsletter-planen).

Übe das in der Academy: [Nach dem Kauf passende E-Mails verschicken](https://academy.mailbeez.com/de/courses/automate-after-a-purchase).
