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

Simulation mode shows which contacts a flow selects. Enable simulation copies to read the prepared email in your own test inbox.

[doc-example]
For a birthday greeting, use a test profile with a birthday inside the sending window. The copy shows the greeting and, if configured, the personal coupon.
[/doc-example]

Open **System → Configuration → Simulation Mode**.

1. Check the mode for the run you’re about to test. Scheduled runs use their own configured mode.
2. To receive a copy, enable **Send copies during simulation** and check **Simulation recipient**. With copies off, an empty inbox is expected. Inspect the selected recipients in the simulation results.
3. If you receive a copy, check the greeting, links and coupon against the test profile. Simulation emails and coupons carry a simulation marker. A simulated coupon can still be redeemable in the shop.
4. Finish inspecting the results before restarting the simulation. Restarting clears its recorded data.

For a complete check using known orders, follow [Test a winback flow](/tutorials-and-recipes/test-winback).
