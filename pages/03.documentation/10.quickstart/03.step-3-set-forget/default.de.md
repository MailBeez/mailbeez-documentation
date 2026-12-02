---
# http://learn.getgrav.org/content/headers
title: "Automatische Verarbeitung prüfen"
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

In [Schritt 2](/quickstart/step-2-choose-your-mailbeez) hast du die Willkommensmail für neue Kunden eingerichtet. Lege jetzt im Shop ein Testkonto an. Beim nächsten automatischen Lauf soll MailBeez das neue Konto auswählen und die persönliche Begrüßung im Simulationsmodus vorbereiten.

## Den ersten Lauf prüfen

1. **Den automatischen Lauf vorbereiten.** Stelle unter [Simulationsmodus](/configbeez/config_simulation) den Versandmodus für geplante Läufe auf Simulation. Möchtest du die Begrüßung auch lesen, aktiviere **Kopien bei Simulationen versenden** und trage unter **Empfänger für Simulationen** dein eigenes Postfach ein.
2. **Ein Kundenkonto registrieren.** Öffne deinen Shop so, wie ihn ein neuer Kunde besucht. Registriere dich mit einer eigenen E-Mail-Adresse, für die es noch kein Kundenkonto gibt. Notiere die Adresse und die Uhrzeit. Für die Willkommensmail genügt die Registrierung.
3. **Den geplanten Lauf abwarten.** Mit einer **Wartezeit nach der Registrierung** von 0 Tagen kommt das Konto beim nächsten automatischen Lauf im Versandfenster des Flows infrage. Hast du eine längere Wartezeit eingestellt, prüfe den ersten Lauf nach Ablauf dieser Frist.
4. **Das Testkonto im Ergebnis finden.** Öffne nach dem Lauf das Simulationsergebnis für **Neue Kunden begrüßen**. Steht die Adresse des Testkontos unter den ausgewählten Empfängern, hat MailBeez die Registrierung erfasst. Wenn du Kopien aktiviert hast, öffne die Begrüßung im Simulationspostfach und prüfe Anrede und Text. Eine separate Kontobestätigung deines Shops kann schon bei der Registrierung eintreffen.

Fehlt die Adresse, prüfe zuerst, ob seit der Registrierung ein automatischer Lauf stattgefunden hat. Bei einem selbst gehosteten Shop kannst du unter [Automatische Verarbeitung](/configbeez/automatische-verarbeitung) nachsehen, was den Lauf auslöst. Hat der Lauf stattgefunden, vergleiche den Zeitpunkt der Registrierung mit der Wartezeit und dem **Höchstalter des Kundenkontos** im [Willkommens-Flow](/mailbeez/create_account).
