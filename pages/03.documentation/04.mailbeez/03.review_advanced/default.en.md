---
title: "Product reviews"
module_subtitle: "Ask for product reviews"
slug: review_advanced
date: 21-06-2011
published: true
publish_date: 21-06-2011
template: docs
visible: true
routes:
    aliases:
        - /documentation/mailbeez/review_reminder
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
        - "Ask for product reviews"
module:
    plans_position: after_guide
    mc_ready: true
    code: review_advanced
    category:
        - mailbeez
    compatiblity:
        - comp_osc
        - comp_cre
        - comp_digi
        - comp_zencart
        - comp_xtc
        - comp_xtcm2
        - comp_gambio
        - comp_saas
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/08/star_plus.png'
    pro: pro
    cert: 'true'
    price: '109 EUR'
    title_en: 'Review Advanced - with Auto-login'
    teaser_en: 'boost you reviews - with autologin and multiple reminders'
    title_de: 'Produktbewertungen Profi'
    teaser_de: 'Optimiere die Bitte um Produktbewertung - mehrstufig mit Autologin'
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

MailBeez invites buyers to review the products they ordered. Allow enough time after delivery for buyers to try them.

Each email step uses the same wording for every product. MailBeez adds review links for eligible items from the buyer’s order. If someone ordered a grinder and beans and has already reviewed the beans, their invitation lists just the grinder.

[doc-example]
After a week of brewing espresso, someone who bought a hand grinder can describe how easily they could adjust the grind.
[/doc-example]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Ask for product reviews**, then choose [doc-options-icon /] **Options → Configure**.

<span id="time-the-invitation-and-r"></span>
<span id="settings-to-check"></span>

[doc-steps]
[doc-step]
**Give buyers time to try the product**

Choose your shipped status under **Order Status Trigger**. Set **Wait after the order status changes** to a delay that allows for delivery and time to try the products, for example 10 days. The delay applies to all qualifying orders. Set **Maximum age of the status change** above that wait to limit how far back MailBeez looks for eligible orders.
[/doc-step]
[doc-step]
**Choose the invitation and reminders**

Use a request that works for anything in the order, such as “Help other shoppers choose. Review an item from your order.”

Set **Number of emails** to one for a single invitation. If you want to remind buyers, **Wait before email 2** counts from the first email and **Wait before email 3** from the second.
[/doc-step]
[doc-step]
**Check where the buyer lands**

Open a product link in a test invitation and check the item and review form. **Open the rating form without another login** controls whether the buyer has to sign in again. Use an order with two products to see how the email handles the selection.
[/doc-step]
[/doc-steps]

## Predict the first invitation

[doc-example]
Lea and Sam each bought a hand grinder. You marked Lea’s order **Shipped** on 1 June and Sam’s on 4 June. The flow waits 10 days, looks back 30 days and runs every afternoon. Both orders changed status in the morning. Neither buyer has reviewed the grinder or received an invitation, and both meet the other sending conditions. Whose address do you expect on 11 June? On which day does the other invitation become due?
[/doc-example]

Count from the status change. Lea’s invitation is due on 11 June. Sam’s is due on 14 June. To check this in your test shop today, use one order marked shipped 10 days ago and another marked shipped 7 days ago. Run the flow in [simulation mode](/configbeez/config_simulation) after the first order’s wait has elapsed. Look for the first buyer’s address in the selected recipients. The second buyer has three days to go.

To follow the invitation from a shipped order to its review form, use [Schedule a review invitation](/cookbook/optimized-review-invite-flow). If a buyer is waiting for an email, [check the scheduled run](/quickstart/step-3-set-forget) and [look up the send](/sending-status).

Try the [review timing exercise in MailBeez Academy](https://academy.mailbeez.com/en/courses/ask-for-product-reviews/trace-invitation). Choose a shop and work out when its buyers have had enough time to use the product.
