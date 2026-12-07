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

MailBeez sends birthday greetings using the date of birth in the customer profile. Choose the birthday itself or send the greeting a few days early, with an optional discount. Order frequency does not affect eligibility. MailBeez checks who has already received a greeting that year.

[doc-example]
You run a chocolate shop and would like to wish your customers a happy birthday. MailBeez can send the greeting automatically. If you’d like to offer a discount on truffles, include a [personal coupon](/tutorials/creating-template-coupons#personalized-coupons). Send the greeting a few days early if you want customers to have time to order for their celebration.
[/doc-example]

To help customers plan a party, use a [Custom Flow to reach them 30 days before their birthday](/mailbeez/custom-flows#30-days-before-a-birthday).

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Send birthday wishes**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose when to send the greeting**

Set **Send before the birthday** to 0 for a greeting on the day or 3 for an early greeting. With **Allow belated greetings**, choose whether a missed run may still send birthday wishes afterwards.
[/doc-step]
[doc-step]
**Set the birthday discount**

Your shop needs coupon support. Choose the template for the discount on truffles under **Coupon Template** and set **Coupon validity**. Fourteen days means fourteen days from sending, even for an early greeting. Include the actual expiry date so the customer knows when to order.
[/doc-step]
[doc-step]
**Read the greeting with a birthday in mind**

Preview the email with a suitable test profile. If the wording says “Today is your birthday”, use a same-day window. For an early email, try “A birthday discount on your favourite truffles”. Check the code and its terms under [Coupons](/content/coupons).
[/doc-step]
[/doc-steps]

To celebrate the date a customer joined your shop, use [Celebrate customer anniversaries](/mailbeez/coupon_anniversary).

## Coupon settings

Leave the coupon selection empty to send birthday wishes on their own. With a coupon selected, check that both the greeting and the offer appear in the birthday email preview.
