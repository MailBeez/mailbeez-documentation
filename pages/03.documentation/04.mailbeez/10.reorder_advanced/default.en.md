---
title: "Reorder reminder"
module_subtitle: "Remind customers to reorder"
slug: reorder_advanced
routes:
    aliases:
        - /documentation/mailbeez/coupon_reorder
        - /documentation/mailbeez/reorder-advanced-with-coupons
date: 15-08-2011
published: true
publish_date: 15-08-2011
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
        - coupon
        - "Remind customers to reorder"
module:
    plans_position: after_guide
    code: reorder_advanced
    category:
        - mailbeez
    compatiblity:
        - comp_cre
        - comp_zencart
        - comp_xtc
        - comp_xtcm2        
        - comp_gambio
        - comp_saas
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/coupon_32.png'
    pro: pro
    cert: 'true'
    price: '99 EUR'
    title_en: 'Reorder Advanced'
    teaser_en: 'Say thanks to your customers, and send them a reorder coupon toward their next purchase'
    title_de: 'Gutschein für die nächste Bestellung'
    teaser_de: 'Bedanken Sie sich beim Kunden für den Einkauf mit einem Gutschein für die nächste Bestellung'
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

MailBeez sends a reorder reminder a set time after the customer’s latest order. You can add a [coupon](/tutorials/creating-template-coupons#personalized-coupons) and choose whether first-time buyers get it too.

To remind only buyers of one product, such as one bag size, use a [product-based Custom Flow](/tutorials-and-recipes/post-purchase-emails#coffee-refills).

[doc-example]
If you sell dog food, you probably have a feel for how long a bag lasts. Say customers usually order a four-kilo bag once a month. MailBeez can remind them 25 days after dispatch, while there’s still time for the next bag to arrive.
[/doc-example]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Remind customers to reorder**, then choose [doc-options-icon /] **Options → Configure**.

<span id="choose-when-an-order-qual"></span>
<span id="settings-to-check"></span>

[doc-steps]
[doc-step]
**Time the reminder**

- **Order Status Trigger**<br>
  Your shipped status.
- **Wait after the order status changes**<br>
  For example 25 days.
- **Maximum age of the status change**<br>
  Longer than the wait.

A newer order replaces the older one as the customer’s latest order.
[/doc-step]
[doc-step]
**Choose who gets the offer**

- **Order Status to Count**<br>
  Which orders count toward the minimum.
- **Number of Orders Before Sending a Reorder Coupon**<br>
  For example 2, to thank repeat buyers only.
- **Reorder reminder limit per customer**<br>
  Counts every reminder, with or without a coupon.
[/doc-step]
[doc-step]
**Check the message against an order**

Choose the offer under **Coupon Template** and check the code and validity in a test email. Enable **Require an empty cart** if customers with food already in their cart receive a separate reminder.
[/doc-step]
[/doc-steps]

To test the two-order minimum, compare a customer with two completed orders and one with a single order. Only the first should qualify.
