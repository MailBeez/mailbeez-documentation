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

Der Assistent zeigt eine Anzahl, ohne einzelne Adressen. Du kannst die Frist auf 90 Tage ändern und vergleichen. Nach Freigabe durch einen Administrator kann er die Auswahl als Zielgruppe speichern. Du kannst auch eine vorhandene Zielgruppe aus [Listen und Segmente](/contacts/lists-segments) verwenden.

> Entwirf für diese Zielgruppe einen Newsletter über unseren neuen
> entkoffeinierten Espresso. Verwende die Kampagne „Kaffeeclub“. Zeige mir
> den Betreff und den Vorschautext für den Posteingang.

Der Assistent speichert einen inaktiven Newsletter in deiner bestehenden Kampagne „Kaffeeclub“. Es wird keine E-Mail verschickt. Prüfe Betreff, Vorschautext und Nachricht unter **Kampagnen → Newsletter**. Siehe [Newsletter vorbereiten](/mailbeez/newsletter).

## Was kannst du fragen?

- **„Welche drei Flows hatten in den letzten 30 Tagen die höchste Klickrate?“**<br>
  Lass dir auch die Zahl der versendeten E-Mails zeigen. So siehst du, ob eine Rate auf 20 oder 2.000 E-Mails beruht. Siehe [Flows & Newsletter](/mailbeez-results/flows-newsletters).
- **„Kann ein Neukunde mit gefülltem Warenkorb zwei Erinnerungen bekommen?“**<br>
  Der Assistent kann Einstellungen zeigen, durch die derselbe Kunde sowohl die [Warenkorberinnerung](/mailbeez/abandoned_cart_advanced) als auch die Einladung zum ersten Kauf bekommt.

## Wer legt die Berechtigungen fest?

Die Berechtigungen legst du je Arbeitsbereich unter **System → Konfiguration → KI-Zugriff (MCP) → KI-Verbindungen** fest.

| Damit der Assistent… | braucht er |
| --- | --- |
| Klickraten vergleichen kann | Zugriff auf Auswertungen |
| eine Zielgruppe in der Vorschau zeigen oder einen Newsletter entwerfen kann | die Berechtigung für Entwürfe |
| eine Zielgruppe speichern oder einen Newsletter aktivieren kann | die Berechtigung, Änderungen anzuwenden, und die Freigabe genau dieser Version durch einen Administrator |

Deaktiviere die Verbindung, um den Zugriff jederzeit zu entziehen.
