---
title: "Simulation Mode"
module_subtitle: "Preview campaign recipients and messages in a test inbox"
slug: config_simulation
date: 28-09-2015
published: true
template: docs
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [core]
author:
    name: admin
metadata:
    author: admin
---

Simulation mode lets you test MailBeez with real shop data without emailing your customers.

## Simulation and Production

The current mode is shown in the upper-right corner of MailBeez. Open the menu there to switch at any time.

- **Simulation**<br>
  MailBeez selects customers and builds each email with real data. Customers receive nothing. If simulation copies are on, the emails go to your simulation address.
- **Production**<br>
  MailBeez sends the emails to the selected customers.

> [!TIP]
> To stop emails to customers immediately, switch to **Simulation**. Emails already handed to the delivery service can’t be recalled.

## Test a run

1. Open **System → Configuration → Simulation Mode**.
2. Enter your test inbox under **Simulation recipient** and enable **Send copies during simulation**. To test automatic runs, also allow scheduled simulations.
3. Start the run in **Simulation**.
4. Open the email in your test inbox. Check the greeting, products and links.

## Test the same case again

When simulation logging is on, MailBeez records who it selected. To test the same customers again, choose **Reset Simulation** beside the mode switch. This clears the previous simulation results, so the next run checks the recipients again.

Practice this in the Academy: [Check the first scheduled run](https://academy.mailbeez.com/en/courses/first-winback/verify-first-scheduled-run).

## Good to know

- A coupon code in a simulation email may be redeemable in your shop.

Try it with [two orders in the winback flow](/tutorials-and-recipes/test-winback).
