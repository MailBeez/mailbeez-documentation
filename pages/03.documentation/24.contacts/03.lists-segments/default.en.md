---
title: "Lists and Segments"
slug: lists-segments
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

A list defines the audience for a newsletter or automation. The source sets the starting group. Filters narrow it down.

## Choose a list source

The sources available depend on your shop and the type of mailing.

| Source | When to use it |
| --- | --- |
| Customers with Optin | Send a newsletter to people who have both a shop account and an active newsletter subscription. |
| All Customers | Build an audience from shop accounts regardless of subscription status. A shop account alone tells you nothing about newsletter signup. |
| Customers without Optin | Select customers whose accounts have no active newsletter subscription. |
| Abandoned Carts | Set up a cart reminder for customers who still have items in their cart. |
| Prospects | Reach contacts who haven’t opened a shop account. To introduce your shop by newsletter, check that they’ve confirmed their subscription. |
| Prospect-List xtcommerce | Use the addresses collected in your shop’s own xtcommerce newsletter list. |

When a [prospect](/contacts/prospects) opens a shop account with the same email address, MailBeez recognises the contact as a customer. Newsletter subscription status is recorded separately.

In Germany, an existing customer may qualify for marketing emails about your own similar goods or services without a newsletter subscription. You must have collected the address in connection with the sale, and the customer must not have objected. When collecting the address and in every marketing email, clearly explain that the customer can object at any time for no more than standard transmission costs. [Section 7(3) of the German UWG](https://www.gesetze-im-internet.de/uwg_2004/__7.html)

## Use a list

1. Open **Contacts → Lists and Segments → New List**. Name the list and choose its source. The source is fixed once you create the list.
2. Set the filters. Check the recipient count and a few of the matching contacts.
3. Select the list as the **Audience** for your newsletter. MailBeez refreshes the selection before sending, taking new contacts, unsubscribes and blocked addresses into account.

## Narrow an audience with filters

[doc-example]
**After a purchase**

Your coffee shop has a new espresso roast. Start with **All Customers** and filter for buyers of your previous espresso roast. Before sending, check which buyers you may email about this offer.
[/doc-example]

[doc-example]
**Before a birthday**

Your party shop wants to give customers time to plan their celebration. Start with **Customers with Optin** and set both ends of the birthday range to **30 days**. On the day you send, the audience includes subscribers whose birthday is exactly 30 days away.
[/doc-example]

[doc-example]
**By age**

For an adults-only workshop, select newsletter subscribers aged 18 or over. The age filter uses the date of birth recorded in the shop.
[/doc-example]

[doc-example]
**By cart contents**

Choose **Abandoned Carts** and filter for a camera you offer buying advice on. Your reminder can then answer questions about that particular model.
[/doc-example]

[doc-example]
**By order status**

To send care instructions for hiking boots, filter by the model purchased and select the order status your shop uses for dispatched orders. Only matching orders with that status count towards the selection.
[/doc-example]
