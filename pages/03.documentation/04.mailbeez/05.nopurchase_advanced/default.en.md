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

Use this flow to offer help to customers who have registered and have yet to place their first order. Invitations stop once the customer orders through their account.

One invitation may be enough. If the customer still hasn’t ordered, you can follow up. You can also include a [personal coupon](/tutorials/creating-template-coupons#personalized-coupons) in whichever email suits the offer. Once the customer places an order through their account, MailBeez stops sending them invitations from this series.

For this test, enable **Require an empty cart** in **Encourage a first order**. In **Remind shoppers about their cart**, leave **Check for previous Orders** off so customers can qualify before their first purchase.

[doc-example]
Lea and Sam opened accounts in your coffee shop on the same day. Neither has ordered, and both have agreed to receive these emails. Lea’s cart is empty. Sam added a hand grinder while signed in, then left the shop. Both accounts and Sam’s saved cart are old enough for the first email and still within the entry windows. Neither customer has received either message. Which address do you expect on the first-order invitation, and which on the cart reminder?
[/doc-example]

[doc-callout type="note" title="Consent for marketing email in Germany"]
Opening a shop account does not in itself give you permission to send marketing emails. If you collected the address at registration and the customer has never bought anything, the existing-customer exception does not apply to this situation. Send the invitation only with the recipient’s prior express consent to these emails. See [section 7 of the German UWG](https://www.gesetze-im-internet.de/uwg_2004/__7.html) and the [MailBeez guide to email advertising in Germany](https://www.mailbeez.de/uber/rechtssicher-email-werbung-ohne-ausdruckliche-einwilligung-senden).
[/doc-callout]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Encourage a first order**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Give the customer time to browse**

To give someone three days to browse, set **First email: waiting period** to three days. **Maximum age for starting the sequence** lets you decide how far back to look for accounts. With a limit of 14 days, someone who registered last week can still receive a first invitation. An account opened a month ago falls outside that window.
[/doc-step]
[doc-step]
**Decide whether to follow up**

For a single invitation, set **Number of emails** to one. To check in once more, choose two. If you set **Wait before email 2** to seven days, the follow-up can go out a week or more after the first email was sent.
[/doc-step]
[doc-step]
**Account for shoppers with items in their cart**

If you already send [cart reminders](/mailbeez/abandoned_cart_advanced), enable **Require an empty cart**. MailBeez skips the general invitation when the cart contains an item, so your cart reminder can refer to the product the shopper chose.
[/doc-step]
[/doc-steps]

## Check your prediction

Run both flows in [simulation mode](/configbeez/config_simulation) in your test shop. Compare the recipients of each flow’s first email with your prediction. Only Lea should appear under **Encourage a first order**. Only Sam should appear under **Remind shoppers about their cart**. Read Lea’s simulated invitation. A line like “How do you brew your coffee? We’d be happy to help you choose” works even though she hasn’t picked a product. Then check that Sam’s reminder shows the hand grinder.

## Coupon settings

To offer a discount in the second email, create a coupon template and select it under **Coupon Template - Second Nopurchase Email**. Leave the template empty on any step where you want to send an invitation without a discount. Preview the email with the offer. Can the customer find the code and tell when it expires?

To reach someone who bought from you before and hasn’t been back for a while, use [Win back inactive customers](/mailbeez/winback_advanced).
