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

The sending mode is always visible in the upper-right corner of MailBeez. Open the menu there to switch between **Simulation** and **Production** at any time.

- **Simulation:** MailBeez selects eligible customers and builds each email with real data from your shop. With simulation copies enabled, the finished emails go to your configured simulation address. Customers receive no email.
- **Production:** MailBeez sends the emails to the selected customers. Check the mode in the upper right before starting a run.

**Emergency stop:** Switch to **Simulation** to stop further MailBeez emails from going to customers. Emails already handed to the delivery service cannot be recalled this way. Switch back to **Production** when customer sending should resume.

## Check and repeat a run

1. Open **System → Configuration → Simulation Mode**. Enter your test inbox under **Simulation recipient** and enable **Send copies during simulation**. To test an automatic run, allow scheduled simulations as well.
2. Start the run in **Simulation**. Open the finished email in your test inbox and check the greeting, products and links. If it contains a coupon, the code may be redeemable in your shop.
3. MailBeez records simulated sends when simulation logging is enabled. To test the same case again, choose **Reset Simulation** beside the mode switch in the upper right. Restarting clears the previous simulation results, so MailBeez can evaluate the recipients again on the next run.

Try it with [two orders in the winback flow](/tutorials-and-recipes/test-winback).
