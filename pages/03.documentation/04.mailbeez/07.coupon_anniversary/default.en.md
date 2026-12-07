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
On 12 June it’ll be a year since a customer opened an account at your tea shop. MailBeez can mark the occasion with a message from you, even if it’s been months since their last order. A few words of thanks might be all you want to send. You could also offer a discount on their next tin of tea.
[/doc-example]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Celebrate customer anniversaries**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose the day for the greeting**

Use 0 under **Send before the registration anniversary** for the anniversary itself. Use 3 if the greeting can arrive up to three days early. **Allow belated greetings** lets a later scheduled run pick up a missed anniversary. Choose a window that still makes sense for your wording.
[/doc-step]
[doc-step]
**Set up an anniversary discount**

To offer a discount, your shop needs coupon support. Under **Coupon Template**, choose the [template for the offer](/tutorials/creating-template-coupons#personalized-coupons). Set **Coupon validity** to 14 if you want the coupon to be valid for two weeks. The two weeks start when the email goes out. Mention any minimum spend or other restriction from the template.
[/doc-step]
[doc-step]
**Check the year, code and expiry**

Use an account whose registration anniversary falls inside your sending window. Compare the anniversary in the greeting with the registration date, then check the issued code under [Coupons](/content/coupons).
[/doc-step]
[/doc-steps]

## Predict the anniversary greeting

[doc-example]
Lea opened her shop account on 12 June last year. Sam opens an account on 12 June this year, before the afternoon run. Both can receive email. The flow runs daily, with the early and late allowances both set to 0. Neither has received an anniversary greeting this year. Whose address should appear on 12 June? When is the other customer’s first anniversary?
[/doc-example]

Lea has completed a year and qualifies on 12 June. Sam’s first anniversary falls on 12 June **next year**. To check the rule today, use two test accounts with today’s month and day of registration, one from last year and one from this year. Run the flow in [simulation mode](/configbeez/config_simulation) and compare the selected address with the registration dates. Only the account from last year should appear.

[Compare two customer accounts in the Academy](https://academy.mailbeez.com/en/courses/celebrate-customer-anniversaries/compare-accounts).

If you allow a late greeting, “Thank you for a year with us” works even when the sending day falls just after the anniversary.

## Coupon settings

Choose whether to include an anniversary coupon. With no template selected, the standard greeting thanks the customer for their loyalty.
