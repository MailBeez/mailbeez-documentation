---
# http://learn.getgrav.org/content/headers
title: "Abmeldelink"
module_subtitle: "Link zur vollständigen Abmeldung einfügen"
slug: filter_add_block_all_url
# menu: Add Block All Link
date: 16-10-2012
published: true
publish_date: 16-10-2012
# unpublish_date: 16-10-2012
template: docs
# theme: false
visible: false
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro, "Link zur vollständigen Abmeldung einfügen"]
module:
    code: 'config_block_admin'
    category: [filterbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
    pro: 'pro'
    cert: 'true'     
# added collection selector

author:
    name: kelly
metadata:
    author: kelly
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

Mit einem Abmeldelink in der Fußzeile können Empfänger mehrere MailBeez-Kampagnen auf einmal abbestellen. Beschreibe am Link, welche Nachrichten die Abmeldung umfasst.

## Den Link zur vollständigen Abmeldung einfügen

Öffne **System → Erweiterungen → Zusatzmodule → Einwilligungen und Sperren** und wähle **Link zur vollständigen Abmeldung einfügen**.

In den Sperreinstellungen kann dein Shop einzelne Module von der vollständigen Abmeldung ausnehmen. Prüfe die Ausnahmen, bevor du in der Fußzeile beschreibst, welche E-Mails abbestellt werden.

Das Hilfsmodul stellt der Vorlage den persönlichen Abmeldelink bereit. Verwende den für die jeweilige Nachricht erzeugten Link. Kopierst du ihn aus einer fremden E-Mail, gehört er weiterhin zu deren Empfänger.

Prüfe die Fußzeile in einer Nachricht an dein eigenes Testkonto. Bietest du zusätzlich die Abmeldung von einer einzelnen Kampagne an, lies beide Linktexte nebeneinander. Wie du prüfst, für welche Kampagnen eine Adresse gesperrt ist, erfährst du unter [E-Mail-Sperren](/filterbeez/filter_check_block_all).
