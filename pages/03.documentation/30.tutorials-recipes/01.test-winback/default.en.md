---
title: "Test a winback flow before sending"
slug: test-winback
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
    tag:
        - "winback test customer"
        - "test customer for winback"
        - "winback eligibility"
        - "test winback"
---

Test which buyers **Win back inactive customers** selects, using two test orders that differ only in when they shipped.

[doc-example]
You choose a 90-day delay. One order shipped 95 days ago, the other 80 days ago. Which buyer do you expect to see in today’s simulation?
[/doc-example]

[doc-steps]
[doc-step]
**Choose two test orders**

Find two customers whose latest order is in your shipped status. One reached that status 95 days ago, the other 80 days ago. Neither should have received the first reminder yet. Note which address belongs to which order.
[/doc-step]
[doc-step]
**Set up the flow**

Under **Campaigns → Automations → MailBeez Flows**, open [Win back inactive customers](/mailbeez/winback_advanced).

- **Target Order Status**<br>
  Your shipped status
- **Target Days Since Last Purchase**<br>
  90
- **Target Days to Look Back**<br>
  120

Use a single email without a coupon. Choose **Simulation** in the upper right. To get a copy, set the [simulation address](/configbeez/config_simulation).
[/doc-step]
[doc-step]
**Run the simulation and compare**

| Order shipped | Expected result |
| --- | --- |
| 80 days ago | Not selected. The reminder is due after 90 days. |
| 95 days ago | Selected. This is your test customer. |
| 125 days ago | Not selected. The order is outside the 120-day lookback. |
[/doc-step]
[doc-step]
**Check the scheduled run**

A manual simulation tests the selection. To test the automatic run, follow [Check the first run](/quickstart/step-3-set-forget#check-the-first-run).
[/doc-step]
[/doc-steps]

## If the 95-day buyer is missing

Check the date of the status change, whether it’s really the customer’s latest order, and whether they already received this email.
