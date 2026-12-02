---
# http://learn.getgrav.org/content/headers
title: Listen Dienst
module_subtitle: "Raster für Produktlisten in E-Mails konfigurieren"
slug: config_list_engine
routes:
    default: /dokumentation/configbeez/config_list_engine
    
# menu: List Engine
date: 18-10-2012
published: true
publish_date: 18-10-2012
# unpublish_date: 18-10-2012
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
    tag: [pro]
module:
    code: 'pro'
    category: [pro]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]   
    pro: 'pro'        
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

[doc-callout type="note" title="Frühere MailBeez-Versionen"]
Hier stellst du die Darstellung einer Produktliste im früheren Vorlagensystem ein. Suchst du die verfügbaren Produktdaten für eine V5-E-Mail, öffne die [Platzhalterübersicht](/content/template-fields). [Referenz für ältere Versionen](/legacy).
[/doc-callout]

<span id="darstellung-von-produkten"></span>Lege im Listen-Dienst fest, wie viele Produktbilder und Spalten eine E-Mail zeigt. Dafür muss das Modul den Listen-Dienst nutzen und seine Produktlistenvorlage die Einstellungen unterstützen.

Öffne die Vorschau für eine Bestellung mit mehreren Artikeln. Ist ein langer Produktname noch lesbar? Sieht die letzte Zeile auch dann gut aus, wenn sie nur ein Produkt enthält?

Ändert sich die Spaltenzahl in der Vorschau nicht, prüfe, welche Produktlistenvorlage die Kampagne verwendet.
