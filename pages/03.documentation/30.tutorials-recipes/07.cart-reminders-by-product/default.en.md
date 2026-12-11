---
title: "Write cart reminders for specific products"
slug: cart-reminders-by-product
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

Send a different cart reminder depending on which product the shopper left behind.

**You need:** a self-hosted shop with the **Abandoned Carts** audience source. The hosted version currently hides this source. For one reminder that lists each shopper’s saved items, use [Cart reminder](/mailbeez/abandoned_cart_advanced) instead.

[doc-example]
Someone choosing a water filter may want to know which machines it fits. Someone choosing beans may want to know the roast level. Each cart gets its own email.
[/doc-example]

## Build the two audiences

[doc-steps]
[doc-step]
**Carts with the water filter**

Open [Contacts → Lists and Segments](/contacts/lists-segments), choose **New List** and select **Abandoned Carts**. Name it “Cart with water filter” and save. Open **Configure segmentation**, choose the filter under **Products in basket** and save.
[/doc-step]
[doc-step]
**Carts with espresso beans**

Create a second **Abandoned Carts** audience. Choose your house espresso under **Products in basket** and the water filter under **Products NOT in basket**. A cart with both now only gets the filter email.
[/doc-step]
[doc-step]
**One email per audience**

Open **Campaigns → Automations → Custom Flows → New Automation** and choose the filter audience. In the email, show where to find the machine’s model number and link to the compatible models. Create a second automation for the espresso audience, for example “Wondering how dark our house espresso is?” with a link to the tasting notes.
[/doc-step]
[/doc-steps]

## Check who gets which email

Test with saved carts from test accounts.

| Cart contains | Filter email | Espresso email |
| --- | --- | --- |
| Water filter only | Yes | No |
| Beans only | No | Yes |
| Both | Yes | No |
| Neither | No | No |

## Good to know

- Check whether the [prebuilt cart reminder](/mailbeez/abandoned_cart_advanced) would contact the same shoppers.
- In Modified Shop, the cart rule can miss a product whose ID is a plain multi-digit number. Test with your real products. If an expected cart is missing, keep the flow inactive.
