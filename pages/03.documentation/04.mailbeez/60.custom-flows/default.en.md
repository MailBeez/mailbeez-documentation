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

With a Custom Flow, you choose the audience, trigger and sequence. Filters let you select buyers of a particular product and exclude those who already bought the matching accessory.

[doc-example]
A customer orders beans every month. Six months after buying an espresso machine, they may also need a water filter. A general winback reminder would miss this regular customer. With a Custom Flow you can look for people who bought that machine and still need the filter. Someone who bought beans yesterday can qualify.
[/doc-example]

## Choose the audience

Start in [Contacts → Lists and Segments](/contacts/lists-segments). Choose **New List** and build an audience of subscribed customers that you can use for an automation.

For the filter reminder, select the machine as the purchased product and exclude buyers of its matching filter. Include the current order statuses that count as a purchase in your shop. Set the age of the last matching machine purchase to around six months.

Before you write the email, check two customers. A machine owner who recently ordered beans should still appear. Another who already bought the filter in a qualifying order should drop out.

## Prepare the email

Open **Campaigns → Automations → Custom Flows → New Automation** and select your saved audience. If your audience offers **Set up with MAIA**, you can start there and follow the prompts to a draft. Write a subject the buyer will recognise, such as “Which water filter fits your espresso machine?” Link directly to the compatible filter.

Review the audience, email and timing before activation. Check whether the same buyers already get a maintenance email about that filter. If they do, add the link to that email so one message covers both needs.

## 30 days before a birthday

A birthday filter lets a Custom Flow reach customers when their next birthday is exactly 30 days away. MailBeez needs a date of birth in the customer profile.

[doc-example]
Your chocolate shop makes pralines to order for birthday parties. A month ahead, customers still have time to choose flavours and agree on quantities with your team. Link to the selection and tell customers when to place their order.
[/doc-example]

1. In **Contacts → Lists and Segments**, create an audience with **Customers with Optin** as the source. Set both the minimum and maximum birthday range to **30 days**.
2. Select this audience in **Campaigns → Automations → Custom Flows → New Automation**. Schedule the first email without an additional delay and set the flow to run every day.
3. Check the audience with two subscribed test customers. If one birthday is 30 days away and the other is 31 days away, only the first customer should be on today’s list.

## Welcome by interest

A newsletter topic lets you tailor the introduction to an interest the customer has already chosen.

[doc-example]
A nursery offers the topic “Balcony vegetables” at signup. A new customer who chose it gets a planting calendar and a way to ask the team about planting dates.
[/doc-example]

Create a list of subscribed customers. Filter by the chosen topic and limit account age to the first few days after registration. Use that list in a Custom Flow with one introductory email. Preview two equally new subscribed accounts with different topics. Only the one that chose balcony vegetables should qualify. If your welcome flow already greets everyone, use the calendar as a follow-up.

## Care after dispatch

Combine a purchased product with its order status to send instructions that apply to that item.

[doc-example]
Your shop sells cast-iron pans. The dispatch notification tells buyers their parcel is on its way. A separate email explains how to season the pan before cooking the first meal.
[/doc-example]

Select subscribed buyers, the pan model and the status your shop uses for dispatched orders. Allow time for delivery before sending the care instructions. Check the audience with a dispatched pan order, a pan order still awaiting dispatch and a dispatched order containing only a spatula. Only the first should qualify.

## Examples to try

For a refill or a spare part, start with what the customer bought. For a reminder about an unfinished order, use **Abandoned Carts** and select the product still in the cart.

[doc-grid columns="2"]
[doc-link-card href="/tutorials-and-recipes/repeat-purchase-recipes#coffee-refills" title="Coffee refills" description="Remind buyers when their usual bag might be running low." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/repeat-purchase-recipes#replacement-filters" title="Replacement filters" description="Reach owners of one machine model around its filter change date." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/repeat-purchase-recipes#compatible-accessories" title="Compatible accessories" description="Offer a scale to pour-over buyers who haven’t bought one." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/post-purchase-emails#first-brew-course" title="First-brew email course" description="Help new owners brew their first cup, then adjust the grind." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/post-purchase-emails#grinder-care" title="Grinder care" description="Send cleaning instructions when the owner is likely to need them." new-tab="false" /]
[doc-link-card href="/tutorials-and-recipes/cart-reminders-by-product" title="Cart reminders by product" description="Send a filter compatibility guide or coffee tasting notes based on what is still in the cart." new-tab="false" /]
[/doc-grid]

For an email everyone should get on the same date, such as the launch of a seasonal roast, [plan a newsletter](/tutorials-and-recipes/plan-a-newsletter).
