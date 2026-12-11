---
title: "Versand & Status"
slug: sending-status
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
    tag:
        - "Bewertungsanfrage nicht versendet"
        - "Bewertungsanfrage nicht angekommen"
        - "Bewertungsanfrage fehlt"
        - "wie kann ich prüfen ob eine E-Mail zugestellt wurde"
        - "wie prüfe ich ob eine E-Mail zugestellt wurde"
        - "wurde meine E-Mail zugestellt"
        - "ist meine E-Mail angekommen"
        - "E-Mail-Zustellung prüfen"
---

Unter **Versand & Status** siehst du, wann MailBeez eine E-Mail verschickt hat und welche Rückmeldung der Zustelldienst dazu gibt. Die Versandzeit allein bestätigt keine Zustellung.

[doc-example]
Ein Kunde wartet auf eine Bewertungsanfrage. Suche nach der E-Mail-Adresse aus der Bestellung. Fehlt der Eintrag, prüfe, wann die Bestellung den [auslösenden Status](/mailbeez/review_advanced) erreicht hat. Erst beim nächsten [geplanten Lauf](/quickstart/step-3-set-forget) nach Ablauf der Wartezeit kann MailBeez die Anfrage verschicken.
[/doc-example]

## Eine E-Mail nachschlagen

1. Öffne **System → Versand & Status → E-Mail-Zustellung → Versand**. Wähle den Zeitraum und suche nach Empfängeradresse, Modul oder Versand-ID.
2. Öffne die **Versanddetails**:
   - **Meldungen** zeigt die letzte Rückmeldung des Zustelldienstes.
   - **Rückläufer** zeigt den Grund für eine Ablehnung, sofern der Dienst ihn meldet.

   Mehr dazu unter [Zustellmeldungen lesen](/grundlagen/e-mail-zustellung#zustellmeldungen).

Fehlt ein erwarteter Eintrag, prüfe die Empfängerauswahl der Kampagne und mögliche [Abmeldungen oder Sperren](/mailbeez-results/contacts). Bei einem Lauf im [Simulationsmodus](/configbeez/config_simulation) gehen aktivierte Versandkopien an die Simulationsadresse.

Übe das in der Academy: [Eine Testmail bis zur Zustellmeldung verfolgen](https://academy.mailbeez.com/de/courses/prepare-shop-email/delivery-status).
