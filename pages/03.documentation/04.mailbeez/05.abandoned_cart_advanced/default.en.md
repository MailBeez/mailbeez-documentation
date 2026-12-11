---
title: "Cart reminder"
module_subtitle: "Remind shoppers about their cart"
slug: abandoned_cart_advanced
date: 20-02-2018
published: true
publish_date: 20-02-2018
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
        - "Remind shoppers about their cart"
module:
    plans_position: after_guide
    mc_ready: true
    code: abandoned_cart_advanced
    category:
        - mailbeez
    compatiblity:
        - comp_cre
        - comp_zencart
        - comp_xtc
        - comp_xtcm2
        - comp_gambio
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/icon_321.png'
    pro: pro
    cert: 'true'
    price: '179 EUR'
    title_en: 'Nopurchase Advanced'
    teaser_en: 'Contact customers who haven''t placed an order'
    title_de: ''
    teaser_de: ''
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

MailBeez reminds customers about items left in their saved cart. Each reminder step uses one template, and MailBeez fills in each customer’s products.

**You need:** a customer account with an email address and a saved cart.

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Remind shoppers about their cart**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose which carts to contact**

- **First email: waiting period**<br>
  For example two days.
- **Maximum age for starting the sequence**<br>
  How old a cart can be when it enters the sequence.
- **Check for previous Orders**<br>
  Enable to contact only people who have bought before.
[/doc-step]
[doc-step]
**Space the messages**

Choose one or more emails under **Number of emails**. For a follow-up, set **Wait before email 2**, for example three days. A repeating sequence has its own wait and interval settings.

Keep the first email a simple reminder. To add a [coupon](/tutorials/creating-template-coupons#personalized-coupons) to the second, choose **Coupon Template - Second Abandoned Cart Email**.
[/doc-step]
[doc-step]
**Test the way back to the shop**

Use a signed-in test account with a qualifying saved cart. Check that the email shows the same products, then follow the link back to the shop.
[/doc-step]
[/doc-steps]

Before you switch it on, [check the first run](/quickstart/step-3-set-forget#check-the-first-run).

## Good to know

- If you also run [First order](/mailbeez/nopurchase_advanced), enable **Require an empty cart** there. Each shopper then gets only one of the two emails. Its page shows how to [test both together](/mailbeez/nopurchase_advanced#check-with-two-test-customers).
- To write different reminders for different products, see [Write cart reminders for specific products](/tutorials-and-recipes/cart-reminders-by-product).

## Coupon settings

Select the coupon only in the step that makes the offer, then preview both emails.
