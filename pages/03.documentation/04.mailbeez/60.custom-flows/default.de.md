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

Mit einem eigenen Flow legst du Zielgruppe, Auslöser und Ablauf selbst fest. Über Filter kannst du etwa Käufer eines bestimmten Produkts auswählen und Kunden ausschließen, die ein passendes Zubehör bereits bestellt haben.

[doc-example]
Eine Kundin bestellt jeden Monat Kaffeebohnen. Ein halbes Jahr nach dem Kauf ihrer Espressomaschine braucht sie vielleicht einen neuen Wasserfilter. Solange die Kundin regelmäßig Bohnen kauft, gibt es kaum eine Kaufpause, die eine Rückgewinnung auslösen würde. Mit einem eigenen Flow kannst du gezielt Käufer dieser Maschine anschreiben, denen der passende Filter noch fehlt. Auch wer gestern Bohnen bestellt hat, kommt dafür infrage.
[/doc-example]

## Zielgruppe auswählen

Öffne [Kontakte → Listen und Segmente](/contacts/lists-segments). Wähle **Neue Zielgruppe** und erstelle für deine Automation eine Liste von Kunden mit Newsletter-Abo.

Wähle für die Filtererinnerung die Maschine als gekauftes Produkt. Schließe Käufer aus, die den passenden Filter bereits bestellt haben. Berücksichtige die aktuellen Bestellstatus, die in deinem Shop als Kauf zählen. Der letzte Kauf dieser Maschine soll etwa sechs Monate zurückliegen.

Prüfe die Auswahl anhand von zwei Kunden. Wer die Maschine besitzt und kürzlich Bohnen bestellt hat, sollte weiterhin in der Liste stehen. Wer den Filter schon mit einem der ausgewählten Bestellstatus gekauft hat, sollte fehlen.

## E-Mail vorbereiten

Öffne **Kampagnen → Automatisierung → Eigene Flows → Neue Automation** und wähle deine gespeicherte Zielgruppe. Siehst du bei der Zielgruppe **Mit MAIA einrichten**, kannst du auch dort beginnen. Der Assistent führt dich zum Entwurf. Nenne im Betreff das Anliegen des Käufers, etwa „Welcher Wasserfilter passt zu deiner Espressomaschine?“ Verlinke direkt zum passenden Filter.

Prüfe vor der Aktivierung Empfänger, Text und Zeitpunkt. Erhalten dieselben Käufer schon eine E-Mail zur Pflege dieser Maschine? Dann kannst du den Filter dort verlinken. So bekommt der Kunde beide Informationen in einer Nachricht.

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

Erstelle eine Liste von Kunden mit Newsletter-Abo. Filtere nach dem gewählten Thema und begrenze das Kontoalter auf die ersten Tage nach der Registrierung. Wähle die Liste für einen eigenen Flow mit einer E-Mail. Prüfe die Auswahl mit zwei Kunden, die sich am selben Tag registriert und unterschiedliche Themen abonniert haben. Nur das Konto mit dem Thema „Balkongemüse“ sollte erscheinen. Begrüßt dein Willkommens-Flow bereits alle neuen Kunden, verschicke den Pflanzkalender als Folgemail.

## Pflege nach dem Versand

Kombiniere das gekaufte Produkt mit dem Bestellstatus, wenn du eine Anleitung zu einem bestimmten Artikel verschicken möchtest.

[doc-example]
Dein Shop verkauft gusseiserne Pfannen. Die Versandbestätigung kündigt das Paket an. In einer eigenen E-Mail erklärst du, wie Käufer die Pfanne vor dem ersten Kochen einbrennen.
[/doc-example]

Wähle Kunden mit Newsletter-Abo, das Pfannenmodell und den Bestellstatus für versendete Ware. Plane vor dem Versand der Anleitung Zeit für die Lieferung ein. Prüfe die Zielgruppe mit drei Testbestellungen. Eine versendete Pfanne gehört dazu. Eine noch offene Pfannenbestellung und eine versendete Bestellung mit nur einem Pfannenwender sollten fehlen.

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
