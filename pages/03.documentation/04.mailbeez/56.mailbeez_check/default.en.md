---
# http://learn.getgrav.org/content/headers
title: "Update check"
module_subtitle: "Receive an email when the update service detects a new module or version"
slug: mailbeez_check
# menu: MailBeez check for update
date: 09-06-2010
published: true
publish_date: 09-06-2010
# unpublish_date: 09-06-2010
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
    tag: [core,depreciated, "MailBeez check for update"]
module:
    code: 'mailbeez_check'
    category: [depreciated]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
    thumbnail: ''
    pro: ''
    cert: ''
    price: ''
    title_en: 'MailBeez Check for Updates'
    teaser_en: ''
    title_de: ''
    teaser_de: ''
    author: 'MailBeez.com'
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

[doc-callout type="note" title="Earlier campaign module"]
To find what changed in a particular release, open the [changelog](/changelog). The earlier module described here sent notices by email. [Legacy reference](/legacy).
[/doc-callout]

When you maintain an older shop, an update notice can save you a trip to the release list. The module emails you when the older update service identifies a new version or module. If no notice arrives, check that scheduled processing runs and that the configured notification address receives email.

Record the installed version when reviewing an update notice. It gives you the starting point for finding relevant changes in the release notes.
