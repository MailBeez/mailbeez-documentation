---
# http://learn.getgrav.org/content/headers
title: "Bewertungseinladung planen"
menu: Bewertungs-Ablauf
slug: optimierter-ablauf-bitte-um-bewertung


original_v4: true
published: true
template: tutorial
# theme: false
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro]

---

Lade Käufer nach der Lieferung zu einer Bewertung ein. Entscheide zuerst, worum es geht:

| Bewertung | Fragt nach | Guter Zeitpunkt |
| --- | --- | --- |
| Shopbewertung | Lieferung und Service, etwa „Ist dein Paket pünktlich angekommen?“ | Kurz nach Ankunft des Pakets |
| Produktbewertung | Dem Artikel selbst | Nach ein paar Tagen Nutzung |

Stelle in der Einladung eine klare Frage.

1. <span id="1-bitte-um-einwilligung"></span>Prüfe die für diese Einladung erfasste [Einwilligung](/configbeez/config_gdpr_consent).
2. Öffne **Kampagnen → Automatisierung → MailBeez Flows** und wähle die Einladung für das gewünschte Bewertungsziel.
3. <span id="2-automatisierte-mail-mit"></span>Wähle den Bestellstatus und eine Wartezeit, die zur Lieferung passt, zum Beispiel fünf Tage nach Versand.
4. <span id="3-anpassung-der-einladung"></span>Teste den Bewertungslink. Versendet das Bewertungsportal die Einladung selbst, prüfe den Inhalt dort.

## Eine Testbestellung verfolgen

1. Setze eine Testbestellung auf versendet. Bei fünf Tagen Wartezeit ist eine Bestellung vom Montag am Samstag fällig. Der nächste [Versandlauf](/configbeez/automatische-verarbeitung) erfasst sie.
2. Öffne die Testmail auf dem Handy. Prüfe, ob der Bewertungslink zum richtigen Shop oder Produkt führt.
3. Verlinkst du zusätzlich den Kundenservice, gib ihm einen eigenen, klar beschrifteten Link.

Fehlt eine Einladung, suche unter [Versand & Status](/sending-status) nach der E-Mail-Adresse aus der Bestellung. Versendet ein Bewertungsdienst die Einladung, prüfe sie dort.

<span id="bewertungseinladungen-verteilen"></span>
## Einladungen auf zwei Bewertungsdienste verteilen

Deine Flows für Google und AUSGEZEICHNET.org laden beide nach dem Versand ein. Jede Bestellung soll nur eine Einladung bekommen, etwa zwei Drittel davon für Google.

**Vorher:** Prüfe Bestellstatus und Wartezeit beider Flows. Die Regel lässt nur Einladungen durch, für die eine Bestellung bereits infrage kommt.

[doc-steps]
[doc-step]
**Die beiden Einladungsflows auswählen**

Öffne [Einladungen verteilen](/filterbeez/filter_check_routing) und wähle **Regeln bearbeiten**. Sind beide Flows installiert, wähle über **Modul hinzufügen** zuerst **Um Bewertungen auf AUSGEZEICHNET.org bitten**, dann **Um Google-Bewertungen bitten**. Stelle die **Verteilung** so ein, dass Google den doppelten Anteil erhält.
[/doc-step]
[doc-step]
**Die Zuordnung an die Bestellung binden**

Öffne **Weitere Optionen** und wähle unter **Zuordnung beibehalten je …** die Option **Bestellung**. Unter **Regeltext (erweitert)** siehst du, wie MailBeez die Aufteilung abbildet.

```text
order_id|mod:3|0|ausgezeichnet_advanced
order_id|mod:3|1,2|googlereviews_advanced
```
[/doc-step]
[doc-step]
**Zwei Bestellungen vor dem Versand prüfen**

Gib unter **Kunden-/Bestell-ID ausprobieren** beide Nummern nacheinander ein. Mit diesen Regeln geht Bestellung `1000` an AUSGEZEICHNET.org und Bestellung `1001` an Google.

Die Vorschau berechnet nur das Ziel. Sie ruft keine Bestellung ab und versendet keine E-Mail. Die Gruppe ergibt sich aus der Bestellnummer, daher können aufeinanderfolgende Bestellungen auch beim selben Dienst landen.

Prüfe im [Simulationsmodus](/configbeez/config_simulation), ob jede geeignete Testbestellung nur die ihr zugeordnete Einladung erhält.
[/doc-step]
[/doc-steps]
