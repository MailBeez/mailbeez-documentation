---
# http://learn.getgrav.org/content/headers
title: "Coupon recipes"
slug: coupon-recipes

routes:
    aliases:
        - /documentation/cookbook/newsletter-related

date: 17-02-2016
original_v4: true
published: true
publish_date: 17-02-2016
template: tutorial
# theme: false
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

<span id="requirement"></span>A signup coupon rewards a confirmed subscription. A gift voucher delivers value someone has already paid for. Start with the recipe that matches your promise to the customer. Your shop needs a supported coupon system for either one.

<span id="coupon-giveaway-for-registering-to-receive-newsletters"></span>

## Give a subscriber a welcome coupon

1. <span id="solution"></span>In [Content → Coupons](/content/coupons), open **Templates**. For example, enter a fixed €5 discount and choose its validity and redemption restrictions.
2. Open [Contacts → Signup Confirmation](/contacts/signup-confirmation). Select the confirmation email for prospects or customers and assign the template if this option is available. Use an inbox you can access to sign up and follow the confirmation link.
3. Open the email that arrives after confirmation. Check the code, its expiry and the discount on an eligible cart in your test shop. If you also accept signups from people with a shop account, repeat the test with that type of account.


## Send a purchased gift voucher

<span id="requirement-1"></span><span id="solution-1"></span><span id="create-a-gift-voucher-product"></span><span id="create-a-dynamic-list-of-recipients-1"></span><span id="create-the-voucher-email"></span>

1. Create a €25 gift voucher as a product in your shop.
2. Build a list of buyers of that product.
3. Assign a €25 coupon template to the voucher email.
4. Check which order statuses your setup treats as paid.
5. In a test shop, place one paid voucher order and one ordinary order. Only the voucher buyer should get a redeemable €25 code.

## Good to know

- Test an order with two vouchers before you allow more than one per order.
- For another value, use a separate product and a matching template.
