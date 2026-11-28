---
title: "Shipping delay notifications"
slug: notification_shipping_delay
template: docs
visible: true
published: true
module:
    code: notification_shipping_delay
    category: [mailbeez]
---

Choose the order statuses that indicate a delay. Set the wait before the first notice and the interval for subsequent reminders.

## Add a goodwill coupon

The first notice sends without a coupon by default. To include one, select a coupon template and its validity in days. Preview the first notice and check that it displays the code. If you use a saved design, add `[[$coupon_code|escape]]` inside `[[if !empty($coupon_code)]]…[[/if]]`.

MailBeez reserves one code per delayed order. A retry uses the same reservation. Periodic reminders continue while the order qualifies and do not issue another coupon.
