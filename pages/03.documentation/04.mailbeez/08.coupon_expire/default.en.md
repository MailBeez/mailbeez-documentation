---
title: "Coupon expiry"
module_subtitle: "Remind shoppers to use their coupon"
slug: coupon_expire
routes:
    aliases:
        - /documentation/mailbeez/coupon-expiry-reminder
date: 03-09-2010
published: true
publish_date: 03-09-2010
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
        - "Remind shoppers to use their coupon"
module:
    plans_position: after_guide
    code: coupon_expire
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
    price: '79 EUR'
    title_en: 'Coupon Expiry Reminder'
    teaser_en: ''
    title_de: 'Gutschein-Ablauf Erinnerung'
    teaser_de: ''
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

MailBeez can remind customers before an issued coupon expires. It checks the remaining validity and permitted uses. The original discount and expiry date still apply.

[doc-example]
“Didn’t I have a coupon for those beans?” If the code expires next week, MailBeez can save your customer a search through their inbox. Send a reminder with the original code, the expiry date and a link to the beans.
[/doc-example]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Remind shoppers to use their coupon**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose how close to expiry to write**

For a reminder about a week ahead, enter 5 under **Minimum remaining validity** and 8 under **Maximum remaining validity**. The lower limit is included and the upper limit is excluded. This gives the scheduled run days five, six and seven before expiry to pick up eligible coupons.
[/doc-step]
[doc-step]
**Include the coupon terms in the reminder**

If the coupon is valid only on coffee beans, enter “Valid on coffee beans only” in the **Description** field of the [coupon template](/configbeez/common_services/config_coupon_engine). Each coupon generated from that template carries this text.

In the email editor, insert the coupon description field next to the code so the customer can see which products the discount covers.
[/doc-step]
[doc-step]
**Preview the reminder**

Under **Coupon Template for preview**, select the coffee bean template. Check that the terms appear next to the code. When MailBeez sends the reminder, it uses the shopper’s expiring coupon.
[/doc-step]
[/doc-steps]
