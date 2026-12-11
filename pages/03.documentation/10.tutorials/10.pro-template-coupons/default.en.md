---
# http://learn.getgrav.org/content/headers
title: "Create a coupon template"
slug: creating-template-coupons
original_v4: true
published: true
template: tutorial

visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro]
---

<span id="personalized-coupons"></span>The MailBeez V5 coupon engine uses a coupon template to generate a unique code for each recipient. The template sets the discount, how long the code is valid and the rules for redeeming it. Your shop needs a supported coupon system.

A clear expiry date gives customers a reason to use the offer in time. With the [Coupon expiry reminder](/mailbeez/coupon_expire), MailBeez reminds them shortly before the coupon expires. Which redemption limits you can set, such as one use per code, depends on your shop’s coupon system.

## Use a coupon template in an email

1. Open **Content → Coupons → Templates** and choose **New Template Coupon**. Set the discount, validity and redemption rules.
2. <span id="assigning-the-template-coupon"></span>Select the template for the email step that should offer the coupon. If the draft doesn’t display the coupon, add a coupon block in the email editor.
3. Preview the email and check that the code and expiry date are easy to find.

## Track redemptions

Open **Content → Coupons → Generated** to find issued codes. Look up the code from the email to check the details of that coupon. If your shop records redemptions, you can see whether the recipient’s code was used.

Practice this in the Academy: [Prepare an offer you can reuse](https://academy.mailbeez.com/en/courses/prepare-shop-email/coupon-template).
