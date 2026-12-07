---
title: "KI-Zugriff (MCP)"
slug: config_mcp
module_subtitle: "Demnächst verfügbar"
coming_soon: true
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

Mit dem geplanten KI-Zugriff über das Model Context Protocol (MCP) kann ein verbundener Assistent wie ChatGPT oder Claude mit den von dir freigegebenen MailBeez-Daten arbeiten. Mit den passenden Berechtigungen kann der Assistent zum Beispiel prüfen, welche Kunden für einen Newsletter infrage kommen, und einen Entwurf für sie vorbereiten.

[doc-example]
Deine Rösterei nimmt einen entkoffeinierten Espresso ins Sortiment. Du möchtest ihn Abonnenten vorstellen, deren letzte Bestellung mindestens 60 Tage zurückliegt.
[/doc-example]

## Einen Newsletter für frühere Käufer vorbereiten

> Bei wie vielen Newsletter-Abonnenten liegt die letzte Bestellung
> mindestens 60 Tage zurück? Zeige mir die Anzahl und die Auswahlkriterien.

Die Vorschau zählt die passenden Kontakte. Du kannst die Frist auf 90 Tage
ändern und beide Ergebnisse vergleichen. Die einzelnen Adressen bleiben
in der Vorschau verborgen. Nach Freigabe durch einen Administrator kann
der Assistent die Auswahl als Zielgruppe speichern. Eine vorhandene
Zielgruppe findest du unter [Listen und Segmente](/contacts/lists-segments).

> Entwirf für diese Zielgruppe einen Newsletter über unseren neuen
> entkoffeinierten Espresso. Verwende die Kampagne „Kaffeeclub“. Zeige mir
> den Betreff und den Vorschautext für den Posteingang.

„Kaffeeclub“ ist in diesem Beispiel eine Kampagne, die du bereits in
MailBeez angelegt hast. Der Assistent speichert den Newsletter als
inaktiven Entwurf. Unter **Kampagnen → Newsletter** kannst du die
Vorschau öffnen und prüfen, ob
Betreff, Vorschautext und Nachricht zusammenpassen. Beim Anlegen wird
keine E-Mail verschickt. [Newsletter vorbereiten](/mailbeez/newsletter)

## Was kannst du fragen?

- **„Welche drei Flows hatten in den letzten 30 Tagen die höchste Klickrate?“**<br>
  Lasse dir zu jeder Klickrate auch die Anzahl der versendeten E-Mails
  zeigen. So siehst du, ob eine Rate auf 20 oder auf 2.000 E-Mails beruht.
  [Flows & Newsletter](/mailbeez-results/flows-newsletters)
- **„Kann ein Neukunde mit gefülltem Warenkorb zwei Erinnerungen bekommen?“**<br>
  Sind die Warenkorberinnerung und die Einladung zum ersten Kauf aktiv,
  kann der Assistent dir zeigen, ob die Einstellungen beider Flows auf
  dieselben Kunden zutreffen könnten. Damit weißt du, welche Auswahlregeln
  du prüfen solltest. [Warenkorberinnerung](/mailbeez/abandoned_cart_advanced)

## Wer legt die Berechtigungen fest?

Unter **System → Konfiguration → KI-Zugriff (MCP) → KI-Verbindungen**
legst du die Berechtigungen je Arbeitsbereich fest. Für den Vergleich der
Klickraten genügt der Zugriff auf Auswertungen. Für die Zielgruppenvorschau
und den Newsletter-Entwurf braucht die Verbindung die Berechtigung für
Entwürfe.

Soll der Assistent eine neue Zielgruppe speichern oder einen Newsletter
aktivieren, braucht er zusätzlich die Berechtigung, Änderungen anzuwenden.
Ein Administrator muss genau die vorliegende Version in MailBeez freigeben.
Du kannst den Zugriff jederzeit entziehen, indem du die Verbindung deaktivierst.
