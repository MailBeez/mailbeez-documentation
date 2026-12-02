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

[doc-example]
You want to introduce an accessory to customers who bought the matching product. Start with customers who subscribe to your newsletter and filter by the product they purchased.
[/doc-example]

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

## Use a list

1. Open **Contacts → Lists and Segments → New List**. Name the list and choose its source. The source is fixed once you create the list.
2. Set the filters. Check the recipient count and a few of the matching contacts.
3. Select the list as the **Audience** for your newsletter. MailBeez refreshes the selection before sending, taking new contacts, unsubscribes and blocked addresses into account.
