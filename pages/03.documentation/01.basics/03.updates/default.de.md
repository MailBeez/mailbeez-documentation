---
# http://learn.getgrav.org/content/headers
title: Aktualisieren des MailBeez Grundsystems
slug: updates
routes:
  default: /dokumentation/updates
  aliases:
    - /dokumentation/installation/config
menu: Aktualisieren
published: true
template: docs
# theme: false
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    category: docs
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

Auf MailBeez.io hält MailBeez das Grundsystem für dich auf dem aktuellen Stand.

Läuft MailBeez auf deinem Shopserver, werden dir verfügbare Updates automatisch in der MailBeez-Administration angeboten. <span id="aktualisierung-per-ftp"></span>Du startest das Update direkt dort und brauchst dafür keinen FTP-Zugang.

## Update über eine Benachrichtigung starten

Notiere vor dem Update die installierte Version. Sichere eigene Änderungen an Dateien des Grundsystems separat, da das Updatewerkzeug diese Dateien ersetzen kann.

1. <span id="aktualisieren-bei-anzeige"></span>Öffne in MailBeez das Menü für verfügbare Updates und wähle **Update Core**.
2. Das Werkzeug prüft den Server, lädt das Paket herunter und prüft die Schreibrechte für alle benötigten Dateien. Behebe gemeldete Rechteprobleme, bevor du fortfährst.
3. Warte, bis das Werkzeug `/mailhive` gesichert und die neuen Dateien geschrieben hat. Öffne die Administration wieder und prüfe die installierte Version.


## Updatewerkzeug direkt öffnen

<span id="manuelles-aktualisieren"></span>Setze in der URL deiner MailBeez-Administration den Parameter `cloudloader_mode=update_core`, etwa `https://shop.example/admin/mailbeez.php?cloudloader_mode=update_core`. Folge denselben Prüfschritten.
