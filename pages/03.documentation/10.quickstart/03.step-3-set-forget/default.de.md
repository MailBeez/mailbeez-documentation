---
# http://learn.getgrav.org/content/headers
title: "Automatische Verarbeitung"
slug: step-3-set-forget
# menu: "Schritt 3: Einstellen & Zurücklehnen"
date: 27-05-2010
published: true
publish_date: 27-05-2010
# unpublish_date: 27-05-2010
template: docs
# theme: false
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: []
# added collection selector

author:
    name: admin
metadata:
    author: admin
#      description: Your page description goes here
#      keywords: HTML, CSS, XML, JavaScript
#      robots: noindex, nofollow
#      og:
#          title: The Rock
#          type: video.movie
#          url: http://www.imdb.com/title/tt0117500/
#          image: http://ia.media-imdb.com/images/rock.jpg
#  cache_enable: false
#  last_modified: true
---

In [Schritt 2](/quickstart/step-2-choose-your-mailbeez) hast du die Willkommensemail für neue Kunden eingerichtet. Schalte jetzt die Simulation ein und lege anschließend im Shop ein Testkonto an. So kannst du beim nächsten automatischen Lauf prüfen, ob MailBeez dein Konto für die Begrüßung auswählt.

## Den ersten Lauf prüfen

[doc-steps]
[doc-step]
**Den automatischen Lauf vorbereiten**

Wähle oben rechts **Simulation**. Erlaube unter [Simulationsmodus](/configbeez/config_simulation) geplante Simulationen. Möchtest du die fertige Begrüßung lesen, aktiviere die Simulationskopien und trage dein Testpostfach ein.
[/doc-step]
[doc-step]
**Ein Kundenkonto registrieren**

Öffne deinen Shop so, wie ihn ein neuer Kunde besucht. Registriere dich mit einer eigenen E-Mail-Adresse, für die es noch kein Kundenkonto gibt. Notiere die Adresse und die Uhrzeit. Für die Willkommensemail genügt die Registrierung.
[/doc-step]
[doc-step]
**Den geplanten Lauf abwarten**

Mit einer **Wartezeit nach der Registrierung** von 0 Tagen kommt das Konto beim nächsten automatischen Lauf im Versandfenster des Flows infrage. Hast du eine längere Wartezeit eingestellt, prüfe den ersten Lauf nach Ablauf dieser Frist.
[/doc-step]
[doc-step]
**Das Testkonto im Ergebnis finden**

Öffne nach dem Lauf das Simulationsergebnis für **Willkommensemail**. Steht die Adresse des Testkontos unter den ausgewählten Empfängern, hat MailBeez die Registrierung erfasst. Wenn du Kopien aktiviert hast, öffne die Begrüßung im Simulationspostfach und prüfe Anrede und Text. Eine separate Kontobestätigung deines Shops kann schon bei der Registrierung eintreffen.
[/doc-step]
[/doc-steps]

Fehlt die Adresse, prüfe zuerst, ob seit der Registrierung ein automatischer Lauf stattgefunden hat. Bei einem selbst gehosteten Shop kannst du unter [Automatische Verarbeitung](/configbeez/automatische-verarbeitung) nachsehen, was den Lauf auslöst. Hat der Lauf stattgefunden, vergleiche den Zeitpunkt der Registrierung mit der Wartezeit und dem **Höchstalter des Kundenkontos** in der [Willkommensemail](/mailbeez/create_account).
