---
title: "Coupon engine"
module_subtitle: "Create individual coupon codes from a shared coupon template"
slug: config_coupon_engine
routes:
    default: /documentation/configbeez/config_coupon_engine
    aliases:
        - /documentation/configbeez/coupon-engine
date: 10-04-2012
published: true
publish_date: 10-04-2012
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
    tag: [pro,coupon]
module:
    code: 'pro'
    category: [pro]
    compatiblity: [comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]   
    pro: 'pro'     
author:
    name: admin
metadata:
    author: admin
---

The coupon engine gives each recipient a personal code. Two settings work together:

| Where | What you set |
| --- | --- |
| [Coupon template](/tutorials/creating-template-coupons#personalized-coupons) | Discount and restrictions |
| Campaign step, for example the birthday flow | How long the code is valid |

## Choose a template

1. Open **System → Configuration** and select **Coupon engine**.
2. Select a template your shop’s coupon system supports. Check discount, restrictions and validity.
3. Look up issued codes under **Content → Coupons → Generated**.

## Describe coupon restrictions

1. Open the template under **Content → Coupons → Templates**.
2. If the offer applies only to coffee beans, select those products and enter “Valid on coffee beans only” under **Description**. If there is a description per language, fill in each language you send in.

Every code generated from the template carries this description. [Coupon expiry reminder](/mailbeez/coupon_expire) shows how to display it beside the code.

## Test a personalized coupon

1. Use a template such as `template_birthday` and set the validity in the campaign step, for example 14 days from sending.
2. Run a simulation and check the code’s value and expiry with your test address.

## Good to know

- A simulation can create a real, redeemable code.
- If your shop already has many codes, a longer code length makes it easier to generate a unique one.
