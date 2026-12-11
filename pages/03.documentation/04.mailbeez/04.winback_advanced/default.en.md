---
title: "Win back customers"
module_subtitle: "Win back inactive customers"
slug: winback_advanced
routes:
    aliases:
        - /documentation/mailbeez/coupon_winback
        - /documentation/mailbeez/coupon_powerpack
        - /documentation/mailbeez/coupon-send-coupon-campaign
date: 09-08-2011
published: true
publish_date: 09-08-2011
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
        - "winback"
        - "inactive customers"
        - pro
        - coupon
        - "Win back inactive customers"
module:
    plans_position: after_guide
    code: winback_advanced
    category:
        - mailbeez
    compatiblity:
        - comp_cre
        - comp_zencart
        - comp_xtc
        - comp_xtcm2
        - comp_gambio
        - comp_saas
    mc_ready: true        
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/09/icon_32.png'
    pro: pro
    cert: 'true'
    price: '179 EUR'
    title_en: 'Winback Advanced'
    teaser_en: 'the ultimate winback machine'
    title_de: 'Kundenrückgewinnung Profi'
    teaser_de: 'Das Profi-Modul zur aktiven Kundenrückgewinnung - mehrstufig mit Gutscheinen'
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

<span id="example-coffee-reorders"></span>

MailBeez emails customers who haven’t ordered for a while. You choose how long to wait and how many reminders to send. A new order stops the reminders.

[doc-example]
A regular customer orders beans every two months. This time, three months go by. An email asking “Running low on coffee?” links straight to their favorite beans. Two weeks later, a second email can add a [coupon](/tutorials/creating-template-coupons#personalized-coupons).
[/doc-example]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Win back inactive customers**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose the orders and timing**

- **Target Order Status**<br>
  The status your shop uses for shipped orders. You can select more than one.
- **Target Days Since Last Purchase**<br>
  How long to wait, for example 90.
- **Target Days to Look Back**<br>
  How far back the first run looks, for example 120. See [below](#who-qualifies-for-the-fir).
[/doc-step]
[doc-step]
**Choose how many emails to send**

Under **Workflow - Number of Winback Emails (1-4+)**, choose a sequence.

| Option | What happens |
| --- | --- |
| **1 Step** | One email |
| **2 Steps** | A second email after **Second Winback Email Delay**, counted from the first email |
| **3 Steps** | A third email after **Third Winback Email Delay**, counted from the second |
| **Loop** | Three emails, then a repeating reminder. **Winback Email Loop Delay and Period** sets the wait and the interval. |

For the coffee example, choose **2 Steps** with a 14-day delay.
[/doc-step]
[doc-step]
**Write the emails**

Link the first email straight to your beans. To add a coupon to the second, choose a template under **Coupon Template - Second Winback Email**.

To show each customer different products, add **Live Content** in the editor. MailBeez picks the products at send time.
[/doc-step]
[/doc-steps]

<span id="check-the-first-run"></span>

Before you switch it on, [check the first run](/quickstart/step-3-set-forget#check-the-first-run) or [test it with two orders](/tutorials-and-recipes/test-winback).

<span id="who-qualifies-for-the-fir"></span>

## How far back the first run looks

When you switch the flow on, some customers are already overdue. The lookback decides how many of them the first run picks up.

| Wait | Lookback | First run includes |
| --- | --- | --- |
| 90 days | 120 days | Customers up to 30 days overdue |
| 90 days | 100 days | Customers up to 10 days overdue |

After that, each run picks up customers as they reach 90 days. Nobody gets the same reminder twice for the same order.

Practice this in the Academy: [Bring past customers back with a ready-made flow](https://academy.mailbeez.com/en/courses/first-winback).

## Good to know

- If you also send cart reminders, **Check For Empty Customer Basket** limits winback to customers with an empty cart.
- Follow-up emails need a customer account. Test separately if you accept guest orders.
- To remind buyers about a specific product, such as a water filter six months after a machine purchase, use a [Custom Flow](/mailbeez/custom-flows) instead.

## Coupon settings

Choose a coupon for each reminder separately and preview each step. A step without a coupon template sends a welcome-back message without a discount.
