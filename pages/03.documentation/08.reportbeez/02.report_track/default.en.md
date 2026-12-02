---
# http://learn.getgrav.org/content/headers
title: "Email tracking report"
module_subtitle: "Review the tracking activity recorded for individual emails"
slug: report_track
menu: "Email tracking report"
date: 03-03-2011
published: true
publish_date: 03-03-2011
# unpublish_date: 03-03-2011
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

[doc-callout type="note" title="Earlier MailBeez versions"]
To find out whether a particular email went out in V5, look up the address under [Sending & status](/sending-status). Below you can trace the same case in the older report. [Legacy reference](/legacy).
[/doc-callout]

“Has my email gone out yet?” To answer that, look for the individual message in the send history. To find a message in the earlier tracking report, select the module and date, then look up the customer. A row marked `[SIM]` belongs to simulation. Look for `PROD` when investigating a live send. Selecting a legend item in [The Beez-O-Graph](/dashboardbeez/dashboard_beez_o_graph) opens the report with that filter applied.

Use the time the email was expected and the customer’s address together. That helps distinguish two different messages the same module prepared for one customer.
