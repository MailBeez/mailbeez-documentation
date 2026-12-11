---
title: "Sending & status"
slug: sending-status
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
    tag:
        - "review invitation not sent"
        - "review invitation not received"
        - "missing review invitation"
        - "how to check if an email was delivered"
        - "was my email delivered"
        - "did my email arrive"
        - "check email delivery"
---

**Sending & status** shows when MailBeez sent an email and what the delivery service reported. A send time alone does not confirm delivery.

[doc-example]
A customer is waiting for a review invitation. Search for the email address on the order. If there is no entry, check when the order reached the [status that starts the waiting period](/mailbeez/review_advanced). The invitation is first eligible for the [scheduled run](/quickstart/step-3-set-forget) after that period ends.
[/doc-example]

## Look up an email

1. Open **System → Sending & status → Email delivery → Sends**. Choose a date range and search by recipient address, module or send ID.
2. Open **Send details**:
   - **Updates** shows the latest event from the delivery service.
   - **Bounces** shows the reason for a rejection, if the service provides one.

   For help interpreting a status, see [Read delivery events](/basics/email-delivery#delivery-events).

If an expected entry is missing, check the campaign’s recipient criteria and any [opt-outs or blocks](/mailbeez-results/contacts). For runs in [Simulation](/configbeez/config_simulation), copies go to the simulation address when enabled.

Practice this in the Academy: [Trace one message from your shop](https://academy.mailbeez.com/en/courses/prepare-shop-email/delivery-status).
