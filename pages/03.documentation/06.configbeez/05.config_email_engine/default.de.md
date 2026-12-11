---
# http://learn.getgrav.org/content/headers
title: "Versandmethode"
module_subtitle: "Einen Versanddienst verbinden und den Absender per Testnachricht prüfen"
slug: config_email_engine
routes:
    aliases:
        - /dokumentation/installation/config_queen/email-engine-configuration
        - /dokumentation/installation/config/config_email_engine

# menu: Email Engine Konfiguration
date: 26-03-2012
published: true
publish_date: 26-03-2012
# unpublish_date: 26-03-2012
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
    tag: [core]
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

Unter **System → Konfiguration → Versandmethode** legst du fest, wie MailBeez deine E-Mails verschickt. Der [Vergleich der drei Versandmethoden](/grundlagen/e-mail-zustellung#methodenvergleich) zeigt, wo du den Versand bei jeder Methode nachverfolgen kannst.

| Methode | Versand über | Ein-Klick-Abmeldung | Gambio-Archiv |
| --- | --- | --- | --- |
| **Shop** | Die Mailfunktion deines Shops | Nein | Gambio speichert jede E-Mail in der Tabelle `emails` |
| **SMTP** | Deinen eigenen Versanddienst | Ja | [Wird umgangen](/grundlagen/e-mail-zustellung#wie-gambio-e-mails-beim-v) |
| **MailBeez.Email** | MailBeez, mit Zustellmeldungen in MailBeez | Ja | [Wird umgangen](/grundlagen/e-mail-zustellung#wie-gambio-e-mails-beim-v) |

Mit der Ein-Klick-Abmeldung können Postfächer wie Gmail eine Abmeldeschaltfläche anzeigen. [So prüfst du die Abmelde-Kopfzeilen in einem Newsletter](/grundlagen/e-mail-zustellung#abmeldung-direkt-im-postf).

## Verbinden und testen

1. Speichere für **SMTP** oder **MailBeez.Email** die Verbindungsdaten deines Anbieters und wähle **Verbindung prüfen**.
2. Bei **MailBeez.Email** findest du unter **Domain-Prüfung** die DNS-Vorgaben für dein Konto.
3. Wähle bei jeder Methode **Test-E-Mail senden…** und schicke die Nachricht an ein eigenes Postfach.
4. Prüfe den sichtbaren Absender. Antworte einmal, um zu sehen, wo Kundenantworten ankommen.

Du kannst an [dieser Testnachricht auch SPF, DKIM und DMARC prüfen](/grundlagen/e-mail-zustellung#testnachricht).

<span id="diese-einstellungen-sind-"></span>

## Schwellenwerte für Versandfehler festlegen

- **Fehlerquote in 1 Stunde**<br>
  Der Standardwert liegt bei 5 %. Die Prüfung setzt mindestens drei Fehler in dieser Stunde voraus.
- **Fehlerquote in 24 Stunden**<br>
  Der Standardwert liegt bei 2 %. Die Prüfung setzt mindestens drei Fehler innerhalb von 24 Stunden voraus.
