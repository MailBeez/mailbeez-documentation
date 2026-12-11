---
# http://learn.getgrav.org/content/headers
title: "Address blocklist"
module_subtitle: "Block email addresses by pattern"
slug: filter_check_pattern_blacklist
routes:
    aliases:
    - /documentation/filterbeez/pattern-blacklist
# menu: Pattern Blacklist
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
    tag: [pro, "Block email addresses by pattern"]
module:
   code: 'filter_check_pattern_blacklist'
   category: [filterbeez]
   compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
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

This filter excludes email addresses that contain a specified string.

[doc-example]
Your team uses a dedicated email domain for test orders. One rule for that domain can exclude those test addresses from customer mailings.
[/doc-example]

## Match a distinctive piece of the address

Open **System → Extensions → Add-ons → Filters** and select **Block email addresses by pattern**.

Enter one literal string per line under **Email address text to block**. The match is case-sensitive and can occur anywhere in the address. Asterisks are treated as text.

For example, `@test.example` matches `alex@test.example` and also `alex@test.example.org`. It leaves `alex@shop.example` alone. Compare the intended matches with a similar address you want to keep before enabling the rule. To block a particular customer across campaigns, see [Customer blocks](/filterbeez/filter_check_block_all).

Practice this in the Academy: [Keep checkout test addresses out of mailings](https://academy.mailbeez.com/en/courses/block-address-patterns).
