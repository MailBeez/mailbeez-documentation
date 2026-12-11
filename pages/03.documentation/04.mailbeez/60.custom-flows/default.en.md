---
title: "Custom Flows"
module_subtitle: "Build an automation from your own entry rules and email steps"
slug: custom-flows
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

With a Custom Flow, you choose the audience, trigger and sequence. Filters let you select buyers of a particular product and leave out those who already bought the matching accessory.

[doc-example]
Six months after buying an espresso machine, a customer may need a water filter. A winback reminder would miss her because she orders beans every month. A Custom Flow can find machine buyers who haven’t bought the filter yet.
[/doc-example]

<span id="choose-the-audience"></span><span id="prepare-the-email"></span>

[doc-steps]
[doc-step]
**Build the audience**

In [Contacts → Lists and Segments](/contacts/lists-segments), choose **New List** and start from subscribed customers. Select:

- the machine as the purchased product, last bought about six months ago
- buyers of the matching filter as excluded
- the order statuses that count as a purchase in your shop
[/doc-step]
[doc-step]
**Check two customers**

A machine owner who recently ordered beans should appear. One who already bought the filter should not.
[/doc-step]
[doc-step]
**Write the email**

Open **Campaigns → Automations → Custom Flows → New Automation** and select the audience. If the audience offers **Set up with MAIA**, you can start a draft there. Use a subject the buyer recognizes, such as “Which water filter fits your espresso machine?”, and link straight to the filter.
[/doc-step]
[doc-step]
**Check before you switch it on**

Review audience, email and timing. If the same buyers already get a maintenance email, add the filter link there instead, so one email covers both.
[/doc-step]
[/doc-steps]

## 30 days before a birthday

A birthday filter lets a Custom Flow reach customers when their next birthday is exactly 30 days away. MailBeez needs a date of birth in the customer profile.

[doc-example]
Your chocolate shop makes pralines to order for birthday parties. A month ahead, customers still have time to choose flavors and agree on quantities with your team. Link to the selection and tell customers when to place their order.
[/doc-example]

1. In **Contacts → Lists and Segments**, create an audience with **Customers with Optin** as the source. Set both the minimum and maximum birthday range to **30 days**.
2. Select this audience in **Campaigns → Automations → Custom Flows → New Automation**. Schedule the first email without an additional delay and set the flow to run every day.
3. Check the audience with two subscribed test customers. If one birthday is 30 days away and the other is 31 days away, only the first customer should be on today’s list.

## Welcome by interest

A newsletter topic lets you tailor the introduction to an interest the customer has already chosen.

[doc-example]
A nursery offers the topic “Balcony vegetables” at signup. A new customer who chose it gets a planting calendar and a way to ask the team about planting dates.
[/doc-example]

1. Create a list of subscribed customers, filtered by the topic and limited to accounts from the first few days after registration.
2. Use the list in a Custom Flow with one introductory email.
3. Check with two new accounts that chose different topics. Only the balcony-vegetables account should qualify.

If your welcome flow already greets everyone, send the calendar as a follow-up.

## Care after dispatch

Combine a purchased product with its order status to send instructions that apply to that item.

[doc-example]
Your shop sells cast-iron pans. The dispatch notification tells buyers their parcel is on its way. A separate email explains how to season the pan before cooking the first meal.
[/doc-example]

1. Select subscribed buyers, the pan model and your status for dispatched orders.
2. Allow time for delivery before sending the care instructions.
3. Check with three test orders: a dispatched pan order, a pan order not yet dispatched and a dispatched order with only a spatula. Only the first should qualify.

## Examples to try

For a refill or a spare part, start with what the customer bought. For a reminder about an unfinished order, use **Abandoned Carts** and select the product still in the cart.

[doc-grid columns="2"]
[doc-link-card href="/tutorials-and-recipes/post-purchase-emails#coffee-refills" title="Coffee refills" description="Remind buyers when their usual bag might be running low." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/post-purchase-emails#replacement-filters" title="Replacement filters" description="Reach owners of one machine model around its filter change date." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/post-purchase-emails#compatible-accessories" title="Compatible accessories" description="Offer a scale to pour-over buyers who haven’t bought one." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/post-purchase-emails#first-brew-course" title="First-brew email course" description="Help new owners brew their first cup, then adjust the grind." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/post-purchase-emails#grinder-care" title="Grinder care" description="Send cleaning instructions when the owner is likely to need them." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/cart-reminders-by-product" title="Cart reminders by product" description="Send a filter compatibility guide or coffee tasting notes based on what is still in the cart." new-tab="false" /]
[/doc-grid]

For an email everyone should get on the same date, such as the launch of a seasonal roast, [plan a newsletter](/tutorials-and-recipes/plan-a-newsletter).

Practice this in the Academy: [Build a custom flow from purchase history](https://academy.mailbeez.com/en/courses/automate-after-a-purchase).
