---
title: "Birthday wishes"
module_subtitle: "Send birthday wishes"
slug: coupon_birthday
date: 26-10-2010
published: true
publish_date: 26-10-2010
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
        - "Send birthday wishes"
module:
    plans_position: after_guide
    mc_ready: true
    code: coupon_birthday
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
    title_en: 'Birthday Coupon'
    teaser_en: ''
    title_de: 'Gutschein zum Geburtstag'
    teaser_de: ''
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

MailBeez sends a birthday greeting using the date of birth in the customer profile, on the day or a few days early. Each customer gets one greeting a year, however often they order.

[doc-example]
Your chocolate shop sends birthday wishes three days early with a [personal coupon](/tutorials/creating-template-coupons#personalized-coupons) for truffles, so customers can still order for their party.
[/doc-example]

To help customers plan a party, use a [Custom Flow to reach them 30 days before their birthday](/mailbeez/custom-flows#30-days-before-a-birthday).

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Send birthday wishes**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose when to send the greeting**

Set **Send before the birthday** to 0 for a greeting on the day or 3 for an early greeting. With **Allow belated greetings**, choose whether a missed run may still send birthday wishes afterward.
[/doc-step]
[doc-step]
**Set the birthday discount**

If your shop supports coupons, choose a template under **Coupon Template** and set **Coupon validity**. The validity counts from sending, even for an early greeting. Show the expiry date in the email.
[/doc-step]
[doc-step]
**Read the greeting with a birthday in mind**

Preview the email with a suitable test profile. Match the wording to the timing: “Today is your birthday” only fits a same-day greeting. Check the code and its terms under [Coupons](/content/coupons).
[/doc-step]
[/doc-steps]

To celebrate the date a customer joined your shop, use [Celebrate customer anniversaries](/mailbeez/coupon_anniversary).

## Coupon settings

Leave the coupon selection empty to send birthday wishes on their own. With a coupon selected, check that both the greeting and the offer appear in the birthday email preview.

Practice this in the Academy: [Send birthday wishes at the right time](https://academy.mailbeez.com/en/courses/send-birthday-wishes).
