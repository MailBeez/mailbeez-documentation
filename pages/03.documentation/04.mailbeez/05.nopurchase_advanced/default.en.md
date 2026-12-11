---
title: "First order"
module_subtitle: "Invite registered customers who haven’t ordered yet to make their first purchase"
slug: nopurchase_advanced
date: 07-10-2011
published: true
publish_date: 07-10-2011
template: docs
visible: true
routes:
    aliases:
        - /dokumentation/mailbeez/nopurchace_advanced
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
        - "Encourage a first order"
module:
    plans_position: after_guide
    mc_ready: true
    code: nopurchase_advanced
    category:
        - mailbeez
    compatiblity:
        - comp_cre
        - comp_zencart
        - comp_xtc
        - comp_xtcm2        
        - comp_gambio
        - comp_saas
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/icon_321.png'
    pro: pro
    cert: 'true'
    price: '179 EUR'
    title_en: 'Nopurchase Advanced'
    teaser_en: 'Contact customers who haven''t placed an order'
    title_de: 'Kunden ohne Kauf - Profi'
    teaser_de: 'Kontaktiere Kunden, welche noch keine Bestellung getätigt haben.'
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

Invite customers who registered but haven’t ordered yet. The invitations stop once the customer orders through their account.

[doc-callout type="note" title="Consent for marketing email in Germany"]
Opening a shop account does not in itself give you permission to send marketing emails. If you collected the address at registration and the customer has never bought anything, the existing-customer exception does not apply. Send the invitation only with the recipient’s prior express consent to these emails. See [section 7 of the German UWG](https://www.gesetze-im-internet.de/uwg_2004/__7.html) and the [MailBeez guide to email advertising in Germany](https://www.mailbeez.de/uber/rechtssicher-email-werbung-ohne-ausdruckliche-einwilligung-senden).
[/doc-callout]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Invite registered customers who haven’t ordered yet to make their first purchase**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Give the customer time to browse**

- **First email: waiting period**<br>
  For example three days.
- **Maximum age for starting the sequence**<br>
  How far back to look. With 14 days, last week’s accounts qualify, but not one from a month ago.
[/doc-step]
[doc-step]
**Decide whether to follow up**

Set **Number of emails** to one or two. With two, **Wait before email 2** sets the gap, for example seven days after the first email.
[/doc-step]
[doc-step]
**Leave carts to the cart reminder**

If you send [cart reminders](/mailbeez/abandoned_cart_advanced), enable **Require an empty cart**. Shoppers with items in their cart then get the cart reminder instead, which can mention the product.
[/doc-step]
[/doc-steps]

<span id="check-with-two-test-customers"></span>

## Check with two test customers

[doc-example]
Lea and Sam registered on the same day and agreed to these emails. Neither has ordered. Lea’s cart is empty. Sam left a hand grinder in his cart.
[/doc-example]

1. Enable **Require an empty cart** here. In **Remind shoppers about their cart**, leave **Check for previous Orders** off.
2. Run both flows in [simulation mode](/configbeez/config_simulation).
3. Only Lea should get the first-order invitation. Only Sam should get **Remind shoppers about their cart**, showing the hand grinder.

Lea’s email works without a product, for example “How do you brew your coffee? We’d be happy to help you choose.”

## Coupon settings

To add a [personal coupon](/tutorials/creating-template-coupons#personalized-coupons) to the second email, select a template under **Coupon Template - Second Nopurchase Email**. Leave it empty for an invitation without a discount. In the preview, check that the code and expiry date are easy to find.

To reach past buyers who haven’t been back for a while, use [Win back inactive customers](/mailbeez/winback_advanced).

Practice this in the Academy: [Help a shopper place their first order](https://academy.mailbeez.com/en/courses/encourage-a-first-order).
