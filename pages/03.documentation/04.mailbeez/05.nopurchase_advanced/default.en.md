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

[doc-example]
Imagine you run a wine shop. Someone opens an account but leaves without placing an order. They might still be choosing a bottle. You can have MailBeez send them a short email a few days later offering a hand. You could ask, “Are you looking for a wine for a particular occasion? Tell me what you have in mind and I’ll suggest a bottle.”
[/doc-example]

[doc-callout type="note" title="Consent for marketing email in Germany"]
Opening a shop account does not in itself give you permission to send marketing emails. If you collected the address at registration and the customer has never bought anything, the existing-customer exception does not apply to this situation. Send the invitation only with the recipient’s prior express consent to these emails. See [section 7 of the German UWG](https://www.gesetze-im-internet.de/uwg_2004/__7.html) and the [MailBeez guide to email advertising in Germany](https://www.mailbeez.de/uber/rechtssicher-email-werbung-ohne-ausdruckliche-einwilligung-senden).
[/doc-callout]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Encourage a first order**, then choose **Options → Configure**.

[doc-steps]
[doc-step]
**Give the customer time to browse**

To give someone three days to choose a wine, set **First email: waiting period** to three days. **Maximum age for starting the sequence** lets you decide how far back to look for accounts. With a limit of 14 days, someone who registered last week can still receive a first invitation. An account opened a month ago falls outside that window.
[/doc-step]
[doc-step]
**Decide whether to follow up**

For a single invitation, set **Number of emails** to one. To check in once more, choose two. If you set **Wait before email 2** to seven days, the follow-up can go out a week or more after the first email was sent.
[/doc-step]
[doc-step]
**Account for shoppers with items in their cart**

If you already send [cart reminders](/mailbeez/abandoned_cart_advanced), enable **Require an empty cart**. MailBeez skips the general invitation when there are bottles in the cart, so your cart reminder can refer to the wines the shopper actually chose.
[/doc-step]
[/doc-steps]

## Coupon settings

To offer a discount in the second email, create a coupon template and select it under **Coupon Template - Second Nopurchase Email**. Leave the template empty on any step where you want to send an invitation without a discount. Preview the email with the offer. Can the customer find the code and tell when it expires?

[Check the first run in a test shop](/quickstart/step-3-set-forget#check-the-first-run) using two otherwise eligible accounts opened within your chosen window. The account without an order should appear in the selection. The one that has already ordered should be absent.

To reach someone who bought from you before and hasn’t been back for a while, use [Win back inactive customers](/mailbeez/winback_advanced).
