---
title: "Customer anniversary"
module_subtitle: "Celebrate customer anniversaries"
slug: coupon_anniversary
date: 26-05-2021
published: true
publish_date: 26-05-2021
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
        - "Celebrate customer anniversaries"
module:
    plans_position: after_guide
    mc_ready: true
    code: coupon_anniversary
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
    title_en: 'anniversary Coupon'
    teaser_en: ''
    title_de: 'Gutschein zum Jahrestag'
    teaser_de: ''
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

MailBeez marks the anniversary of a customer’s shop registration. It uses the signup date and checks whether the greeting has already been sent for that year.

[doc-example]
A customer opened an account at your tea shop a year ago on June 12. That day, they get a short thank-you, perhaps with a discount on their next tin of tea, even if they haven’t ordered for months.
[/doc-example]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Celebrate customer anniversaries**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose the day for the greeting**

- **Send before the registration anniversary**<br>
  0 for the day itself, 3 for up to three days early.
- **Allow belated greetings**<br>
  Lets a later run pick up a missed anniversary.

Choose a window that fits your wording.
[/doc-step]
[doc-step]
**Set up an anniversary discount**

If your shop supports coupons, choose a [template](/tutorials/creating-template-coupons#personalized-coupons) under **Coupon Template** and set **Coupon validity**, for example 14 days from sending. Mention any minimum spend or other restriction.
[/doc-step]
[doc-step]
**Check the year, code and expiry**

Use an account whose registration anniversary falls inside your sending window. Compare the anniversary in the greeting with the registration date, then check the issued code under [Coupons](/content/coupons).
[/doc-step]
[/doc-steps]

## Check with two test accounts

Use two test accounts registered on today’s date: one last year, one this year. Run the flow in [simulation mode](/configbeez/config_simulation). Only last year’s account should appear. The other has its first anniversary next year.

Practice this in the Academy: [Choose an account for the test](https://academy.mailbeez.com/en/courses/celebrate-customer-anniversaries/compare-accounts).

## Good to know

If you allow belated greetings, use wording such as “Thank you for a year with us” that still fits a few days later.

## Coupon settings

Choose whether to include an anniversary coupon. With no template selected, the standard greeting thanks the customer for their loyalty.
