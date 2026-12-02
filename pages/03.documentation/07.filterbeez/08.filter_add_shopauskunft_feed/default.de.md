---
# http://learn.getgrav.org/content/headers
title: "Shopauskunft-Bewertungen in E-Mails"
module_subtitle: "Shopauskunft-Bewertungen mit dem früheren Vorlagensystem in E-Mails einfügen"
slug: filter_add_shopauskunft_feed
menu: "Shopauskunft-Bewertungen in E-Mails"
date: 03-05-2011
published: true
publish_date: 03-05-2011
# unpublish_date: 03-05-2011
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
    tag: [pro, "Shopauskunft Bewertungen in Emails einfügen"]
module:
    code: 'config_shopauskunft_rss_importer'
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

[doc-callout type="note" title="Frühere MailBeez-Versionen"]
In V5 kannst du unter [Externe Dienste](/extensions/integrationen) eine Bewertungsintegration auswählen. [Zur Referenz für ältere Versionen](/legacy).
[/doc-callout]

Du möchtest in der nächsten Willkommensmail zeigen, was ein Käufer bei Shopauskunft über deine Lieferung geschrieben hat. Zeige Bewertungen aus der Integration [Bewertungen von Shopauskunft importieren](/configbeez/integrations/config_shopauskunft_integration) in E-Mails mit dem früheren Vorlagensystem. Prüfe zuerst, ob Bewertungen vorliegen. Installiere und aktiviere anschließend das Anzeigemodul.

Prüfe eine aktuelle Shopauskunft-Bewertung in der vorgesehenen E-Mail. Können Leser erkennen, dass die Bewertung deinen Shop betrifft und von Shopauskunft stammt?

## Bewertung in die Vorlage einfügen

<span id="installation"></span>Soll die Bewertung nur in einer Kampagne erscheinen, öffne deren Inhaltsvorlage. Für alle E-Mails mit demselben Design öffnest du die gemeinsame Hauptvorlage. Füge den folgenden Platzhalter in die HTML-Fassung ein.

```smarty
{$content.rss.shopauskunft.html}
```

Verwende in der Textfassung den entsprechenden Textplatzhalter.

```smarty
{$content.rss.shopauskunft.txt}
```

Die Ausgabevorlagen liegen in `mailhive/configbeez/config_shopauskunft_rss_importer/templates`.

```text
rss_email_html.tpl  
rss_email_txt.tpl
```

Für eine eigene Darstellung kannst du in der Vorlagenschleife auf die Bewertungsfelder zugreifen.

```smarty
{assign var=feed_feed value=$data.feed.shopauskunft}
{section name=item loop=$feed_feed}
  {$feed_feed[item].rating_stars}
  {$feed_feed[item].text}<br>
  {$feed_feed[item].user_deeplink}<br>
  {$feed_feed[item].date|date_format}
{/section}
```

<span id="anzeigeoptionen"></span>Lege fest, wie viele Bewertungen erscheinen sollen und wie viele Sterne sie mindestens haben müssen (drei bis fünf). Wähle, ob die neuesten passenden Bewertungen erscheinen oder die Reihenfolge zufällig sein soll.
