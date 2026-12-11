---
title: "Post-purchase emails"
slug: post-purchase-emails
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

A Custom Flow can help buyers get started with a product or remind them when to reorder. The product and purchase date decide who gets the email and when. All examples use subscribed buyers and your shop’s order statuses for completed purchases.

## First-brew course

[doc-example]
After their pour-over brewer arrives, the buyer gets a recipe for a first cup. A week later, a second email gives a tip on grind size.
[/doc-example]

[doc-steps]
[doc-step]
In [Contacts → Lists and Segments](/contacts/lists-segments), select subscribed buyers of the brewer model. Allow time for delivery.
[/doc-step]
[doc-step]
Create a [Custom Flow](/mailbeez/custom-flows) for this audience. In the first email, give the coffee and water quantities and link to the recipe. Check the link in a test email.
[/doc-step]
[doc-step]
For the follow-up, choose **Next email**, set **Days** to 7 and select **Create draft**. The week starts when the first email is sent.
[/doc-step]
[/doc-steps]

<span id="grinder-care"></span><span id="coffee-refills"></span><span id="replacement-filters"></span><span id="compatible-accessories"></span>

## More recipes

| Recipe | Who to select | Check |
| --- | --- | --- |
| Grinder care | Buyers of the grinder model, one month after purchase | A buyer from yesterday should not qualify. |
| Coffee refills | Buyers whose last one-kilo bag was 28 to 35 days ago | A buyer who reordered last week should not qualify. |
| Replacement filters | Buyers of the machine 175 to 185 days ago, excluding buyers of the filter | Buying beans in between doesn’t matter. |
| Compatible accessories | Buyers of the brewer two to three weeks ago, excluding buyers of the scale | An order with both items should not qualify. |

Link each email to the exact product or manual it’s about.

Practice this in the Academy: [Test a reorder reminder for one pack](https://academy.mailbeez.com/en/courses/automate-after-a-purchase/shop-practice).
