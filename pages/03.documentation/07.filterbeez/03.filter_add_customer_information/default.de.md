---
# http://learn.getgrav.org/content/headers
title: "Kundendaten"
module_subtitle: "Weitere Kundendaten in E-Mails einfügen"
slug: filter_add_customer_information
routes:
    aliases:
        - /dokumentation/filterbeez/erweiterte-kundendaten
# menu: Erweiterte Kundendaten
date: 26-09-2011
published: true
publish_date: 26-09-2011
# unpublish_date: 26-09-2011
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
    tag: [pro, "Weitere Kundendaten in E-Mails einfügen"]
module:
   code: 'filter_add_customer_information'
   category: [filterbeez]
   compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
   pro: 'pro'
   cert: 'true'      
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

Das Zusatzmodul stellt gespeicherte Kundendaten in der E-Mail-Vorlage bereit. Damit kannst du etwa den Firmennamen aus der Standardadresse übernehmen. Berücksichtige beim Schreiben auch Kundenkonten, in denen das Feld leer ist.

## Ein Feld aus der Standardadresse verwenden

Öffne **System → Erweiterungen → Zusatzmodule → Kundendaten und Inhalte** und wähle **Weitere Kundendaten in E-Mails einfügen**.

Der Firmenname steht der Vorlage als `$data.customer.company` zur Verfügung. Er stammt aus der Standardadresse des Kundenkontos. Ein Paket kann an eine andere Firma oder Filiale gehen. Verwende dieses Feld deshalb dort, wo es um den Kontoinhaber geht.

Wähle unter [Vorschau & Testdaten](/configbeez/vorschau-testdaten) nacheinander ein Konto mit Firmennamen und eines ohne Firmennamen. Prüfe, ob der gespeicherte Firmenname erscheint und der Satz auch ohne Firmennamen vollständig ist.
