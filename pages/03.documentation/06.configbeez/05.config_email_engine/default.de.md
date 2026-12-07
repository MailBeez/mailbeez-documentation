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

Unter **System → Konfiguration → Versandmethode** legst du fest, wie MailBeez deine E-Mails verschickt. Wähle **Shop** für die Mailfunktion deines Shops, **SMTP** für deinen eigenen Versanddienst oder **MailBeez.Email**, wenn du Zustellmeldungen in MailBeez sehen möchtest. Der [Vergleich der drei Versandmethoden](/grundlagen/e-mail-zustellung#methodenvergleich) zeigt dir, wo du den Versand bei jeder Methode nachverfolgen kannst.

- **Gambio-Archiv.** Bei der Versandmethode **Shop** speichert Gambio jede MailBeez-Nachricht in der Tabelle `emails`.
  Mit **SMTP** oder **MailBeez.Email** kannst du [das Archiv umgehen](/grundlagen/e-mail-zustellung#wie-gambio-e-mails-beim-v).
- **Ein-Klick-Abmeldung.** Wähle **SMTP** oder **MailBeez.Email**, damit Postfächer wie Gmail eine Abmeldeschaltfläche anzeigen können.
  [So prüfst du die Abmelde-Kopfzeilen in einem Newsletter](/grundlagen/e-mail-zustellung#abmeldung-direkt-im-postf).

Speichere für **SMTP** oder **MailBeez.Email** die Verbindungsdaten deines Anbieters. Wähle danach **Verbindung prüfen**. Bei **MailBeez.Email** findest du unter **Domain-Prüfung** die DNS-Vorgaben für dein Konto.

Wähle für einen Test mit einer der drei Methoden **Test-E-Mail senden…** und schicke die Nachricht an ein eigenes Postfach. Prüfe den sichtbaren Absender und antworte einmal, um zu sehen, wo Kundenantworten ankommen. Du kannst an [dieser Testnachricht auch SPF, DKIM und DMARC prüfen](/grundlagen/e-mail-zustellung#testnachricht).

<span id="diese-einstellungen-sind-"></span>

## Schwellenwerte für Versandfehler festlegen

- **Fehlerquote in 1 Stunde**<br>
  Der Standardwert liegt bei 5 %. Die Prüfung setzt mindestens drei Fehler in dieser Stunde voraus.
- **Fehlerquote in 24 Stunden**<br>
  Der Standardwert liegt bei 2 %. Die Prüfung setzt mindestens drei Fehler innerhalb von 24 Stunden voraus.
