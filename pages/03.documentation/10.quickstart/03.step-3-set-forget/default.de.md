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

Lege im Shop ein Testkonto an und prüfe, ob der nächste automatische Lauf es erfasst. Im Simulationsmodus erreicht die Willkommensemail keine echten Kunden.

## Den ersten Lauf prüfen

[doc-steps]
[doc-step]
**Simulation einschalten**

Wähle oben rechts **Simulation**. Erlaube unter [Simulationsmodus](/configbeez/config_simulation) geplante Simulationen. Möchtest du die E-Mail selbst lesen, aktiviere die Simulationskopien und trage dein Testpostfach ein.
[/doc-step]
[doc-step]
**Ein Testkonto registrieren**

Öffne deinen Shop und registriere dich mit einer eigenen E-Mail-Adresse, für die es noch kein Kundenkonto gibt. Notiere die Uhrzeit.
[/doc-step]
[doc-step]
**Den nächsten Lauf abwarten**

Mit einer **Wartezeit nach der Registrierung** von 0 Tagen aus [Schritt 2](/quickstart/step-2-choose-your-mailbeez) kommt das Konto beim nächsten automatischen Lauf im Versandfenster des Flows infrage.
[/doc-step]
[doc-step]
**Das Konto im Ergebnis finden**

Öffne das Simulationsergebnis für **Willkommensemail**. Deine Testadresse sollte unter den ausgewählten Empfängern stehen. Wenn du Kopien aktiviert hast, lies die E-Mail in deinem Testpostfach.
[/doc-step]
[/doc-steps]

## Wenn die Adresse fehlt

1. Prüfe, ob seit der Registrierung ein automatischer Lauf stattgefunden hat. Bei einem selbst gehosteten Shop erklärt [Automatische Verarbeitung](/configbeez/automatische-verarbeitung), was einen Lauf auslöst.
2. Vergleiche die Uhrzeit der Registrierung mit der Wartezeit und dem **Höchstalter des Kundenkontos** in der [Willkommensemail](/mailbeez/create_account).

## Gut zu wissen

- Dein Shop schickt bei der Registrierung vielleicht eine eigene Kontobestätigung. Diese E-Mail kommt nicht von MailBeez.
- Hast du eine längere Wartezeit eingestellt, prüfe den ersten Lauf nach Ablauf dieser Frist.
