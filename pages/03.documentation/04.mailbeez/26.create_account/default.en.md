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

Send each new customer a personal welcome after they register. Introduce the people behind your shop and say who to ask for help.

Registration starts the flow, so customers who order straight away get the welcome too. To reach customers who haven’t ordered yet, use [First order](/mailbeez/nopurchase_advanced).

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

- **Wait after registration**<br>
  0 sends on the next scheduled run, 1 waits a day.
- **Maximum account age**<br>
  Must be longer than the wait. With 7 days, the first run only includes accounts from the past week.
[/doc-step]
[doc-step]
**Write a personal greeting**

Open the welcome email in the email editor. Insert the first-name placeholder in the greeting and sign off with the name of the person welcoming your customers. If you invite replies, use a reply address your team reads.
[/doc-step]
[/doc-steps]

Before you switch it on:

- Preview the email with a test account and check the first name.
- Send yourself a test and reply to it. Check that the reply reaches your team.
- [Check the first run](/quickstart/step-3-set-forget#check-the-first-run) to see which accounts qualify.

Practice this in the Academy: [Write a welcome email with an optional coupon](https://academy.mailbeez.com/en/courses/write-with-optional-fields).

## Good to know

If your shop also sends an automatic account confirmation, the welcome arrives as a separate email.

## Offer a welcome coupon

1. Select a template under **Welcome coupon**. Each recipient gets a personal code. For no discount, leave **No coupon** selected.
2. **Coupon validity in days** defaults to 14 days from sending.
3. If the email doesn’t show the coupon yet, add a coupon block in the email editor. The preview shows a sample code and expiry date.
