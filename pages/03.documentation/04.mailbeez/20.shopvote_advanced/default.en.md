---
title: "SHOPVOTE"
module_subtitle: "Ask for reviews on SHOPVOTE"
slug: shopvote_advanced
date:  02-11-2015
published: true
publish_date: 02-11-2015
template: docs
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category:
        - docs
    tag:
        - pro
        - "Ask for reviews on SHOPVOTE"
module:
    plans_position: after_guide
    code: shopvote_advanced
    category:
        - mailbeez
    compatiblity:
        - comp_osc
        - comp_cre
        - comp_digi
        - comp_zencart
        - comp_xtc
        - comp_xtcm2        
        - comp_gambio
        - comp_saas
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2013/06/top_64.png'
    pro: pro
    cert: 'true'
    price: '99 EUR'
    title_en: 'ShopVote.de Advanced'
    teaser_en: 'Advanced Features: Delay for international orders, multiple Order status, recognition of regular customers'
    title_de: 'ShopVote.de Profi'
    teaser_de: 'Profi-Features: Verzögerung für internationale Bestellungen, Stammkunden-Erkennung und mehr'
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

MailBeez invites buyers to review your shop on SHOPVOTE after delivery. You can set an interval before inviting the same buyer again.

[doc-example]
A regular customer buys the same bag of cat food every month. You’d like a SHOPVOTE review of your delivery and service, but not after every bag. With a 90-day minimum interval, next month’s order doesn’t trigger another invitation.
[/doc-example]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Ask for reviews on SHOPVOTE**, then choose [doc-options-icon /] **Options → Configure**.

<span id="space-out-shopvote-invita"></span>
<span id="settings-to-check"></span>

[doc-steps]
[doc-step]
**Use the shop’s review link**

Paste the SHOPVOTE review link for your store into **Your ShopVote URL**. Open a preview and follow the link. Check that a buyer can recognize your store on the page that opens.
[/doc-step]
[doc-step]
**Choose the first eligible day**

- **Set Order Status**<br>
  Your shipped status.
- **Wait after the order status changes**<br>
  Enough time for delivery.
- **Maximum age of the status change**<br>
  Longer than the wait.
- **Additional delay for international deliveries**<br>
  Extra days for deliveries abroad.
[/doc-step]
[doc-step]
**Set a gap for regular customers**

Set **Minimum interval between invitations**, for example 90 days for a monthly cat-food order.

| Buyer | Qualifies now? |
| --- | --- |
| Got a SHOPVOTE invitation last month | No, still inside the 90 days |
| Never got one | Yes |
[/doc-step]
[/doc-steps]

Check the planned run against a test order using [Schedule a review invitation](/cookbook/optimized-review-invite-flow).
