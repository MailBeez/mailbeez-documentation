---
# http://learn.getgrav.org/content/headers
title: "E-Mail-Sperren"
module_subtitle: "E-Mail-Versand für einzelne Kunden sperren"
slug: filter_check_block_all
# menu: Block Customer Administration Check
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
    tag: [pro, "E-Mail-Versand für einzelne Kunden sperren"]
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

Eine Versandsperre kann eine Adresse aus mehreren Kampagnen ausschließen, auch wenn der Kontakt die Bedingungen eines Flows erfüllt. Suche nach der E-Mail-Adresse, um zu prüfen, für welche Kampagnen die Sperre gilt.

## Den Umfang einer Sperre prüfen

Öffne **System → Erweiterungen → Zusatzmodule → Einwilligungen und Sperren** und wähle **E-Mail-Versand für einzelne Kunden sperren**.

Suche unter [Auswertung → MailBeez → Kontakte](/mailbeez-results/contacts) in **Abmeldungen & Sperren** nach der E-Mail-Adresse der Bestellung. Gilt der Eintrag für alle Module oder für eine einzelne Kampagne? Module, die dein Shop ausdrücklich von der globalen Sperre ausnimmt, können weiterhin senden. Betrifft der Eintrag nur Bewertungseinladungen, prüfe die Nachbestell-Erinnerung gesondert.

Findest du keine passende Sperre, kontrolliere den Bestellstatus und die Wartezeit des Flows. Suche die Adresse anschließend unter [Versand & Status](/sending-status). Eine Lücke im Versandverlauf allein belegt noch keine Abmeldung.

Übe das in der Academy: [Welche E-Mails sind für diese Adresse gesperrt?](https://academy.mailbeez.com/de/courses/understand-unsubscribe-scope/check-the-block).
