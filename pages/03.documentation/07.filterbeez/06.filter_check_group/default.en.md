---
# http://learn.getgrav.org/content/headers
title: "Customer groups"
module_subtitle: "Choose which customer groups receive emails"
slug: filter_check_group
# menu: Customer Group Filter
date: 27-05-2011
published: true
publish_date: 27-05-2011
# unpublish_date: 27-05-2011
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
    tag: [pro, "Choose which customer groups receive emails"]
module:
    code: 'filter_check_group'
    category: [filterbeez]
    compatiblity: [comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_cre,comp_saas]
    pro: 'pro'
    cert: 'true'
    price: '99 EUR'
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

The customer group filter lets you choose which shop customer groups are eligible for each flow. Use it to restrict a retail offer to retail customers.

## Choose the groups for each flow

Open **System → Extensions → Add-ons → Filters** and select **Choose which customer groups receive emails**.

[doc-steps]

[doc-step]
**Assign groups to the module**

Open **Assign groups**, find the refill flow and select the retail group. Review the selection when you install another flow. If you allow no group for a module, the filter excludes everyone with a customer account from it.
[/doc-step]

[doc-step]
**Check both sides of the rule**

Choose a retail and a wholesale account with otherwise similar orders. Only the retail account should pass this filter for the refill flow. Recipients without a matching customer account pass this filter, so use a separate audience rule if your offer also needs to exclude them.
[/doc-step]

[/doc-steps]

The shop must provide customer groups.

Practice this in the Academy: [Choose customer groups for a mailing](https://academy.mailbeez.com/en/courses/select-customer-groups).
