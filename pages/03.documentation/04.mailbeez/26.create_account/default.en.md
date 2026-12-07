---
title: "Welcome email"
module_subtitle: "Welcome new customers"
slug: create_account
date: 10-05-2011
published: true
publish_date: 10-05-2011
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
        - "Welcome new customers"
module:
    plans_position: after_guide
    code: create_account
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
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/05/icon_32.png'
    pro: pro
    cert: 'true'
    price: '29 EUR'
    title_en: 'Welcome Email'
    teaser_en: 'Send a welcome email to new customers'
    title_de: 'Willkommens Email'
    teaser_de: 'Sende eine Begr&uuml;ssung an neue Kunden'
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

Send each new customer a personal welcome when they register with your shop. Introduce the people behind the store and let the customer know who to ask for help. If your shop sends an automatic account confirmation, the customer receives your welcome email as a separate message. You choose when MailBeez sends it.

Registration triggers the flow, so a customer who orders straight away can still receive your welcome. To reach customers who have yet to place an order, use [Encourage a first order](/mailbeez/nopurchase_advanced).

[doc-example]

Hi Lea,

I’m Anna. Welcome to our bike shop! My team and I spend most of the day in the workshop. If you’re looking at a spare part and wondering whether it’ll fit your bike, just reply to this email. A photo of the old part is often all we need to point you in the right direction.

Happy riding,

Anna

[/doc-example]

For a more personal introduction, use a [Custom Flow to welcome subscribers by interest](/mailbeez/custom-flows#welcome-by-interest).

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Welcome new customers**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose when to send the welcome**

Set **Wait after registration** to 0 so MailBeez can send the welcome on its next scheduled run. To wait a day, enter 1. Set **Maximum account age** higher than the wait. With a maximum age of 7 days, the first run only includes accounts opened less than a week ago.
[/doc-step]
[doc-step]
**Write a personal greeting**

Open the welcome email in the email editor. Insert the first-name placeholder in the greeting and sign off with the name of the person welcoming your customers. If you invite replies, use a reply address your team reads.
[/doc-step]
[/doc-steps]

Preview the email with a test account. Does the greeting use the right first name? Send yourself a test email and reply to it to make sure the reply reaches your team. To check which accounts qualify before sending, see [Check the first run](/quickstart/step-3-set-forget#check-the-first-run).

## Offer a welcome coupon

To offer new customers a discount, select a template under **Welcome coupon**. Each recipient gets a personal code. **Coupon validity in days** defaults to 14 days from sending. To send a welcome message without a discount, leave **No coupon** selected.

Open the welcome email in the email editor. If the design doesn’t already show the coupon, add a coupon block where you mention the offer. The preview shows a sample code and its expiry date.
