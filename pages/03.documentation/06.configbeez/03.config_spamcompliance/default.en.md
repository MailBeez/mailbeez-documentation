---
# http://learn.getgrav.org/content/headers
title: Spam Compliance
module_subtitle: "Review consent requirements and the scope of unsubscribe links in earlier versions"
slug: config_spamcompliance
# menu: Antispam Regeln
date: 20-04-2012
published: true
publish_date: 20-04-2012
# unpublish_date: 20-04-2012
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

[doc-callout type="note" title="Earlier module settings"]
To set subscription requirements or the scope of an unsubscribe link in V5, open [Anti-Spam & Consent](/configbeez/config_spamcompliance_advanced). The settings below belong to the older version. [Legacy reference](/legacy).
[/doc-callout]

A regular customer orders from you but hasn’t subscribed to the newsletter. Should this campaign consider their address? In this older configuration, first choose which recipients need a newsletter subscription to qualify. Then decide the scope of the unsubscribe link. A module-level block stops mail from that module. A global block applies across MailBeez modules. Check the choice using a test address before changing a live campaign.

Think through what a customer expects after using an unsubscribe link on a review invitation. Your wording should match the scope of the preference the link actually saves.
