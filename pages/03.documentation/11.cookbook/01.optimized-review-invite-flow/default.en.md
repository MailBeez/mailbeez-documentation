---
title: "Schedule a review invitation"
slug: optimized-review-invite-flow
template: tutorial
visible: true
published: true
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro]
---

Invite buyers to review after delivery. First decide what the review is about:

| Review | Asks about | Good time to ask |
| --- | --- | --- |
| Store review | Delivery and service | Soon after the parcel arrives |
| Product review | The item itself | After a few days of use |

Ask one clear question in the invitation.

1. Check the [consent](/configbeez/config_gdpr_consent) recorded for this invitation.
2. Open **Campaigns → Automations → MailBeez Flows** and choose the invitation for the review destination.
3. Select the qualifying order status and a delay that allows for delivery, for example five days after dispatch.
4. Test the review link. If the platform sends the invitation itself, check the content there.

## Follow a test order

1. Mark a test order as shipped. With a five-day wait, Monday’s order is due on Saturday. The next [processing run](/configbeez/automatic-processing) picks it up.
2. Open the test email on a phone. Check that the review link leads to the right shop or product.
3. If you also link to customer support, give it a separate, clearly labeled link.

If an invitation is missing, look up the order’s email address under [Sending & status](/sending-status). If a review service sends the invitation, check it there.

<span id="split-review-invitations"></span>
## Split invitations between two review services

Your Google and AUSGEZEICHNET.org flows both invite buyers after dispatch. Each order should get just one invitation, about two thirds of them for Google.

**Before you start:** check order status and timing in both flows. The rule only lets through invitations an order already qualifies for.

[doc-steps]
[doc-step]
**Choose the two invitation flows**

Open [Review distribution](/filterbeez/filter_check_routing) and choose **Edit rules**. With both flows installed, use **Add module** to select **Ask for reviews on AUSGEZEICHNET.org** first and **Ask for Google reviews** second. Under **Distribution**, give Google twice the share of AUSGEZEICHNET.org.
[/doc-step]
[doc-step]
**Keep the assignment with the order**

Open **More options** and choose **Order** under **Keep the assignment per…**. In **Rule text (advanced)** you can see how MailBeez represents that split.

```text
order_id|mod:3|0|ausgezeichnet_advanced
order_id|mod:3|1,2|googlereviews_advanced
```
[/doc-step]
[doc-step]
**Check two orders before going live**

Under **Try a customer/order ID**, enter each number in turn. With these rules, order `1000` goes to AUSGEZEICHNET.org and order `1001` to Google.

The preview only calculates the destination. It doesn’t look up an order or send an email. Groups come from the order number, so consecutive orders can also go to the same service.

Use [Simulation Mode](/configbeez/config_simulation) and check that each qualifying test order gets only its assigned invitation.
[/doc-step]
[/doc-steps]
