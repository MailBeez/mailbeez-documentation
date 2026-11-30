---
field_modules:
  - {"code":"ausgezeichnet_advanced","name":"AUSGEZEICHNET.org","guide":"/mailbeez/ausgezeichnet_advanced"}
  - {"code":"notification_backorder","name":"Backorder updates","guide":"/mailbeez/notification_backorder"}
  - {"code":"birthday","name":"Birthday greetings","asset":"birthday.svg"}
  - {"code":"coupon_birthday","name":"Birthday wishes","guide":"/mailbeez/coupon_birthday"}
  - {"code":"abandoned_cart_advanced","name":"Cart reminder","guide":"/mailbeez/abandoned_cart_advanced","groups":[{"code":"base:abandoned_cart_advanced","name":"Steps 1–3"},{"code":"abandoned_cart_advanced_step4","name":"Step 4"}]}
  - {"code":"coupon_expire","name":"Coupon expiry","guide":"/mailbeez/coupon_expire"}
  - {"code":"coupon_anniversary","name":"Customer anniversary","guide":"/mailbeez/coupon_anniversary"}
  - {"code":"nopurchase_advanced","name":"First order","guide":"/mailbeez/nopurchase_advanced","groups":[{"code":"base:nopurchase_advanced","name":"Steps 1–3"},{"code":"nopurchase_advanced_step4","name":"Step 4"}]}
  - {"code":"googlereviews_advanced","name":"Google reviews","guide":"/mailbeez/googlereviews_advanced"}
  - {"code":"coupon_review_idealo","name":"Idealo: Coupon for Reviews","asset":"module-default.svg"}
  - {"code":"idealo_advanced","name":"idealo reviews","guide":"/mailbeez/idealo_advanced"}
  - {"code":"mailbeez_feedback","name":"MailBeez Feedback","asset":"module-default.svg"}
  - {"code":"mailchimp","name":"MailChimp Modules","asset":"mailchimp.svg"}
  - {"code":"mb_newsletter","name":"Newsletter","guide":"/mailbeez/newsletter","groups":[{"code":"base:mb_newsletter","name":"Module"},{"code":"mb_newsletter_optin","name":"Prospect opt-in / Customer opt-in"},{"code":"mb_newsletter_optin_coupon","name":"Prospect confirmation"},{"code":"mb_newsletter_optin_customers_coupon","name":"Customer confirmation"}]}
  - {"code":"notification_products","name":"Notification Backorder","asset":"notification_products.svg"}
  - {"code":"numinix_sc_balance_reminder","name":"Numinix balance reminder","asset":"numinix_sc_balance_reminder.svg"}
  - {"code":"numinix_sc_review_reward","name":"Numinix review rewards","asset":"module-default.svg"}
  - {"code":"notification_order_status","name":"Order status","guide":"/mailbeez/notification_order_status"}
  - {"code":"payment_inadvance_dunning","name":"Prepayment reminder","guide":"/mailbeez/payment_inadvance_dunning"}
  - {"code":"review_advanced","name":"Product reviews","guide":"/mailbeez/review_advanced"}
  - {"code":"coupon_referral_honey","name":"ReferralHoney coupons","asset":"module-default.svg","groups":[{"code":"base:coupon_referral_honey","name":"Module"},{"code":"coupon_referral_honey_step1","name":"Step 1"},{"code":"coupon_referral_honey_step2","name":"Step 2"},{"code":"coupon_referral_honey_step3","name":"Step 3"},{"code":"coupon_referral_honey_step5","name":"Step 5"}]}
  - {"code":"reorder_advanced","name":"Reorder reminder","guide":"/mailbeez/reorder_advanced"}
  - {"code":"coupon_review","name":"Review Reward Coupon","asset":"module-default.svg"}
  - {"code":"notification_shipping_delay","name":"Shipping delay notifications","asset":"notification_shipping_delay.svg","groups":[{"code":"notification_shipping_delay_step1","name":"Step 1"},{"code":"base:notification_shipping_delay","name":"Step 2"}]}
  - {"code":"shopauskunft_advanced","name":"Shopauskunft","guide":"/mailbeez/shopauskunft_advanced"}
  - {"code":"coupon_review_shopauskunft","name":"Shopauskunft rewards","asset":"module-default.svg"}
  - {"code":"coupon_review_shopperapproved","name":"Shopper Approved: Coupon for Reviews","asset":"module-default.svg"}
  - {"code":"shopperapproved_advanced","name":"Shopper Approved Advanced","asset":"module-default.svg"}
  - {"code":"shopperapproved_products_advanced","name":"Shopper Approved Product Survey Advanced","asset":"module-default.svg"}
  - {"code":"shopvote_advanced","name":"SHOPVOTE","guide":"/mailbeez/shopvote_advanced"}
  - {"code":"coupon_review_shoprating","name":"Store review rewards","asset":"module-default.svg"}
  - {"code":"shoprating_advanced","name":"Store reviews","guide":"/mailbeez/shoprating_advanced"}
  - {"code":"shoprating","name":"Store reviews (Simple)","asset":"module-default.svg"}
  - {"code":"trustedshops_advanced","name":"Trusted Shops","guide":"/mailbeez/trustedshops_advanced"}
  - {"code":"trustpilot_advanced","name":"Trustpilot","guide":"/mailbeez/trustpilot_advanced"}
  - {"code":"trustpilot_advanced_bgl","name":"Trustpilot Advanced - Direct Invite with Business Generated Links","asset":"trustpilot_advanced_bgl.svg"}
  - {"code":"trustpilot_advanced_ul","name":"Trustpilot unique links","asset":"trustpilot_advanced_ul.svg"}
  - {"code":"payment_invoice_dunning","name":"Unpaid invoices","guide":"/mailbeez/payment_invoice_dunning","groups":[{"code":"base:payment_invoice_dunning","name":"Steps 1–4"},{"code":"payment_invoice_dunning_step5","name":"Step 5"}]}
  - {"code":"mailbeez_check","name":"Update check","asset":"module-default.svg"}
  - {"code":"create_account","name":"Welcome email","guide":"/mailbeez/create_account"}
  - {"code":"winback_advanced","name":"Win back customers","guide":"/mailbeez/winback_advanced","groups":[{"code":"base:winback_advanced","name":"Step 1"},{"code":"winback_advanced_step2","name":"Steps 2–4"}]}
title: "Email template placeholders"
slug: template-fields
template: template-fields
visible: true
published: true
taxonomy:
    category: [docs]
---

Suppose you’re asking a customer to review the coffee they ordered. The email editor can insert their first name. The product review flow also supplies the items they can review. Use the [field table](#find-a-placeholder) to see what your module and sending step can supply.

## Insert a field in the email editor

Write `[[$firstname]]` or use the shortcut `[[FIRSTNAME]]`. For a greeting that also works when a guest leaves their name blank, use a condition:

```smarty
[[if $firstname]]Hello [[$firstname|escape]],[[else]]Hello,[[/if]]
```

Field names are case-sensitive. The editor also recognizes `[[LASTNAME]]`, `[[EMAIL]]` and `[[CUSTOMER_ID]]`. A single pair of brackets such as `[$firstname]` does not insert a field.

## Show the products from a review invitation

In the HTML body of [Product reviews](/mailbeez/review_advanced), insert the installed review list. Each product links to its own review form.

```smarty
[[$list_engine.productlist_review_responsive_columns_v2]]
```

To change how each item looks, edit the **List Engine template**. The example below belongs in a `list_<name>.tpl` file under `configbeez/config_list_engine/templates/`. The List Engine reads Smarty with curly braces. Keep the square brackets inside `$products[product]`: they select the current item. Replacing the outer braces with `[[…]]` or `[…]` leaves the list instructions as text.

```smarty
{section name=product loop=$products}
  <a href="{$products[product].link|escape}">
    {if $products[product].image_path}
      <img src="{mailbeez_img_engine_url
        img_url=$products[product].image_path
        fx_render='format=png&width=262&height=294&mode=resize&bgcolor=ffffff'}"
        width="131" alt="">
    {/if}
    {$products[product].name|escape}
  </a>
{/section}
```

A product without a photo keeps its linked name. An empty list produces no links. For your own `list_coffee.tpl`, insert `[[$list_engine.productlist_coffee]]` in the email body. If you write a loop directly in the **email editor**, give the current row a name so the editor can read its fields:

```smarty
[[foreach $products as $product]]
  <a href="[[$product.link|escape]]">[[$product.name|escape]]</a>
[[/foreach]]
```

## Find a placeholder

In the editor, choose `[]` to insert a placeholder at the cursor, even when smileys are disabled. The picker currently offers first name, last name, email address and any coupon fields available to the step. You can still enter other supported placeholders from the table below directly in your template.

Choose a module or search by field name. Steps with the same fields share one entry. Choose a placeholder to copy it, including its brackets. Selecting a module shows the fields available across its steps. Example URLs are abbreviated. A customer, order or shop can leave a field empty. Use the main-template entries when working on the shared email layout.

When a row shows a condition, replace the ellipsis between the opening and closing tags with the text you want to show.

For example, [Welcome email](/mailbeez/create_account) supplies a code when **Welcome coupon** has a valid assignment. Put the offer inside `[[if !empty($coupon_code)]]…[[/if]]`. In invoice reminders, select the formatted total with `[[$orders_total.ot_total.text]]`. For abandoned carts, the gallery uses the `content_products_cart` content block. Installed filters can add further fields.

For an AI-assisted draft, give the writer the module, the step and the placeholders you selected. For example, “Write a second product review invitation. Use the installed review list, and greet guests without a first name with ‘Hello’.”

Coupon fields in the table describe what a step can supply. The editor and preview use the selected template for that step or newsletter item. Keep every part of an optional offer inside the condition, including any promise in the subject or preheader. The first shipping delay notice can include one goodwill coupon per order.

When a step has no available coupon, the editor flags saved wording such as “Your coupon is inside” and names the affected part of the email. Review that language’s subject, preheader, HTML or plain text. You can edit the wording, put the offer inside the coupon condition, or configure a coupon for the step. The warning leaves your saved text as written.

<!-- template-field-matrix -->

<div class="field-filters compat-controls" hidden>
<div class="compat-platform-field" data-picker-slot></div>
<label>Find a placeholder<input type="search" class="reference-field"></label>
<output aria-live="polite"></output>
</div>

<table class="field-table">
<thead><tr>
<th scope="col">Placeholder</th>
<th scope="col">Description</th>
<th scope="col">Example</th>
<th scope="col">Modules</th>
</tr></thead><tbody>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 birthday base:birthday coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 googlereviews_advanced base:googlereviews_advanced coupon_review_idealo base:coupon_review_idealo idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 mailbeez_feedback base:mailbeez_feedback mailchimp mailchimp_test mb_newsletter base:mb_newsletter mb_newsletter_optin mb_newsletter_optin_coupon mb_newsletter_optin_customers mb_newsletter_optin_customers_coupon notification_products base:notification_products notification_products_step1 notification_products_step2 numinix_sc_balance_reminder base:numinix_sc_balance_reminder numinix_sc_review_reward base:numinix_sc_review_reward notification_order_status base:notification_order_status payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3 coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step2 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopauskunft_advanced base:shopauskunft_advanced coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved shopperapproved_advanced base:shopperapproved_advanced shopperapproved_products_advanced base:shopperapproved_products_advanced shopvote_advanced base:shopvote_advanced coupon_review_shoprating base:coupon_review_shoprating shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 shoprating base:shoprating trustedshops_advanced base:trustedshops_advanced trustpilot_advanced base:trustpilot_advanced trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 mailbeez_check base:mailbeez_check create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$firstname]]</code><br><code>[[FIRSTNAME]]</code></th>
<td>First name, if given</td>
<td data-label="Example">Alex</td>
<td data-label="Modules"><details><summary>41 modules</summary>AUSGEZEICHNET.org<br>Backorder updates<br>Birthday greetings<br>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Google reviews<br>Idealo: Coupon for Reviews<br>idealo reviews<br>MailBeez Feedback<br>MailChimp Modules<br>Newsletter<br>Notification Backorder<br>Numinix balance reminder<br>Numinix review rewards<br>Order status<br>Prepayment reminder<br>Product reviews<br>ReferralHoney coupons<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications<br>Shopauskunft<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Shopper Approved Advanced<br>Shopper Approved Product Survey Advanced<br>SHOPVOTE<br>Store review rewards<br>Store reviews<br>Store reviews (Simple)<br>Trusted Shops<br>Trustpilot<br>Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links<br>Unpaid invoices<br>Update check<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 birthday base:birthday coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 googlereviews_advanced base:googlereviews_advanced coupon_review_idealo base:coupon_review_idealo idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 mailbeez_feedback base:mailbeez_feedback mailchimp mailchimp_test mb_newsletter base:mb_newsletter mb_newsletter_optin mb_newsletter_optin_coupon mb_newsletter_optin_customers mb_newsletter_optin_customers_coupon notification_products base:notification_products notification_products_step1 notification_products_step2 numinix_sc_balance_reminder base:numinix_sc_balance_reminder numinix_sc_review_reward base:numinix_sc_review_reward notification_order_status base:notification_order_status payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3 coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step2 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopauskunft_advanced base:shopauskunft_advanced coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved shopperapproved_advanced base:shopperapproved_advanced shopperapproved_products_advanced base:shopperapproved_products_advanced shopvote_advanced base:shopvote_advanced coupon_review_shoprating base:coupon_review_shoprating shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 shoprating base:shoprating trustedshops_advanced base:trustedshops_advanced trustpilot_advanced base:trustpilot_advanced trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 mailbeez_check base:mailbeez_check create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$lastname]]</code><br><code>[[LASTNAME]]</code></th>
<td>Last name</td>
<td data-label="Example">Weber</td>
<td data-label="Modules"><details><summary>41 modules</summary>AUSGEZEICHNET.org<br>Backorder updates<br>Birthday greetings<br>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Google reviews<br>Idealo: Coupon for Reviews<br>idealo reviews<br>MailBeez Feedback<br>MailChimp Modules<br>Newsletter<br>Notification Backorder<br>Numinix balance reminder<br>Numinix review rewards<br>Order status<br>Prepayment reminder<br>Product reviews<br>ReferralHoney coupons<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications<br>Shopauskunft<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Shopper Approved Advanced<br>Shopper Approved Product Survey Advanced<br>SHOPVOTE<br>Store review rewards<br>Store reviews<br>Store reviews (Simple)<br>Trusted Shops<br>Trustpilot<br>Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links<br>Unpaid invoices<br>Update check<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 birthday base:birthday coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 googlereviews_advanced base:googlereviews_advanced coupon_review_idealo base:coupon_review_idealo idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 mailbeez_feedback base:mailbeez_feedback mailchimp mailchimp_test mb_newsletter base:mb_newsletter mb_newsletter_optin mb_newsletter_optin_coupon mb_newsletter_optin_customers mb_newsletter_optin_customers_coupon notification_products base:notification_products notification_products_step1 notification_products_step2 numinix_sc_balance_reminder base:numinix_sc_balance_reminder numinix_sc_review_reward base:numinix_sc_review_reward notification_order_status base:notification_order_status payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3 coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step2 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopauskunft_advanced base:shopauskunft_advanced coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved shopperapproved_advanced base:shopperapproved_advanced shopperapproved_products_advanced base:shopperapproved_products_advanced shopvote_advanced base:shopvote_advanced coupon_review_shoprating base:coupon_review_shoprating shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 shoprating base:shoprating trustedshops_advanced base:trustedshops_advanced trustpilot_advanced base:trustpilot_advanced trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 mailbeez_check base:mailbeez_check create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$email_address]]</code><br><code>[[EMAIL]]</code></th>
<td>Delivery address, sometimes the review service’s</td>
<td data-label="Example">alex@example.test</td>
<td data-label="Modules"><details><summary>41 modules</summary>AUSGEZEICHNET.org<br>Backorder updates<br>Birthday greetings<br>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Google reviews<br>Idealo: Coupon for Reviews<br>idealo reviews<br>MailBeez Feedback<br>MailChimp Modules<br>Newsletter<br>Notification Backorder<br>Numinix balance reminder<br>Numinix review rewards<br>Order status<br>Prepayment reminder<br>Product reviews<br>ReferralHoney coupons<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications<br>Shopauskunft<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Shopper Approved Advanced<br>Shopper Approved Product Survey Advanced<br>SHOPVOTE<br>Store review rewards<br>Store reviews<br>Store reviews (Simple)<br>Trusted Shops<br>Trustpilot<br>Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links<br>Unpaid invoices<br>Update check<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 birthday base:birthday coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 googlereviews_advanced base:googlereviews_advanced coupon_review_idealo base:coupon_review_idealo idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 mailbeez_feedback base:mailbeez_feedback mailchimp mailchimp_test mb_newsletter base:mb_newsletter mb_newsletter_optin mb_newsletter_optin_coupon mb_newsletter_optin_customers mb_newsletter_optin_customers_coupon notification_products base:notification_products notification_products_step1 notification_products_step2 numinix_sc_balance_reminder base:numinix_sc_balance_reminder numinix_sc_review_reward base:numinix_sc_review_reward notification_order_status base:notification_order_status payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3 coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step2 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopauskunft_advanced base:shopauskunft_advanced coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved shopperapproved_advanced base:shopperapproved_advanced shopperapproved_products_advanced base:shopperapproved_products_advanced shopvote_advanced base:shopvote_advanced coupon_review_shoprating base:coupon_review_shoprating shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 shoprating base:shoprating trustedshops_advanced base:trustedshops_advanced trustpilot_advanced base:trustpilot_advanced trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 mailbeez_check base:mailbeez_check create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$customers_id]]</code><br><code>[[CUSTOMER_ID]]</code></th>
<td>Shop account ID</td>
<td data-label="Example">381</td>
<td data-label="Modules"><details><summary>41 modules</summary>AUSGEZEICHNET.org<br>Backorder updates<br>Birthday greetings<br>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Google reviews<br>Idealo: Coupon for Reviews<br>idealo reviews<br>MailBeez Feedback<br>MailChimp Modules<br>Newsletter<br>Notification Backorder<br>Numinix balance reminder<br>Numinix review rewards<br>Order status<br>Prepayment reminder<br>Product reviews<br>ReferralHoney coupons<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications<br>Shopauskunft<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Shopper Approved Advanced<br>Shopper Approved Product Survey Advanced<br>SHOPVOTE<br>Store review rewards<br>Store reviews<br>Store reviews (Simple)<br>Trusted Shops<br>Trustpilot<br>Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links<br>Unpaid invoices<br>Update check<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$storename]]</code></th>
<td>Shop name</td>
<td data-label="Example">Café Uno</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$storeowner]]</code></th>
<td>Shop owner</td>
<td data-label="Example">Kim Weber</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$storecompany]]</code></th>
<td>Company name or shop name</td>
<td data-label="Example">Café Uno GmbH</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$storeurl]]</code></th>
<td>Storefront URL</td>
<td data-label="Example">https://shop.test/</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$store_url]]</code></th>
<td>Storefront URL from the connector</td>
<td data-label="Example">https://shop.test/</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$catalog_server]]</code></th>
<td>Catalog URL</td>
<td data-label="Example">https://shop.test/shop/</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$catalog_server_ssl]]</code></th>
<td>Secure catalog URL</td>
<td data-label="Example">https://shop.test/shop/</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$root_catalog]]</code></th>
<td>Catalog URL with shop directory</td>
<td data-label="Example">https://shop.test/shop/</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$page_contact_us]]</code></th>
<td>Contact page, if available</td>
<td data-label="Example">https://…/contact</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$page_customer_support]]</code></th>
<td>Support page, usually the contact page</td>
<td data-label="Example">https://…/contact</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$page_my_account]]</code></th>
<td>Account page, if available</td>
<td data-label="Example">https://…/account</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$page_password]]</code></th>
<td>Password page, if available</td>
<td data-label="Example">https://…/account/password</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$mailhive_path]]</code></th>
<td>MailBeez directory within the shop</td>
<td data-label="Example">mailhive/</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$blank_img]]</code></th>
<td>Transparent spacer image</td>
<td data-label="Example">…/blank.gif</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$themes_root]]</code></th>
<td>Base URL for shared template files</td>
<td data-label="Example">…/common/templates</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$modules_root]]</code></th>
<td>Base URL for module files</td>
<td data-label="Example">…/mailhive/mailbeez/</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$block_url]]</code></th>
<td>Personal unsubscribe link</td>
<td data-label="Example">…?ma=block&amp;…</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$module_code]]</code></th>
<td>Sending module ID</td>
<td data-label="Example">review_advanced</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$iteration]]</code></th>
<td>Send reference, often an order or event ID</td>
<td data-label="Example">1042</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$module_iteration]]</code></th>
<td>Module ID and send reference</td>
<td data-label="Example">review_advanced::1042</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>[[$list_unsubscribe_post]]</code></th>
<td>Unsubscribe URL for the email header</td>
<td data-label="Example">…?ma=block&amp;…</td>
<td data-label="Modules">All sending modules</td></tr>
<tr data-contexts="*">
<th scope="row"><code>{$subject}</code></th>
<td>Finished subject line</td>
<td data-label="Example">Your coffee</td>
<td data-label="Modules">Main template</td></tr>
<tr data-contexts="*">
<th scope="row"><code>{$preheader}</code></th>
<td>Inbox preview text</td>
<td data-label="Example">How was it?</td>
<td data-label="Modules">Main template</td></tr>
<tr data-contexts="*">
<th scope="row"><code>{$body}</code></th>
<td>Finished email content</td>
<td data-label="Example">Hello Alex, …</td>
<td data-label="Modules">Main template</td></tr>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced googlereviews_advanced base:googlereviews_advanced shopauskunft_advanced base:shopauskunft_advanced shopperapproved_advanced base:shopperapproved_advanced shopvote_advanced base:shopvote_advanced trustedshops_advanced base:trustedshops_advanced trustpilot_advanced base:trustpilot_advanced trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul">
<th scope="row"><code>[[$customers_email_address]]</code></th>
<td>Customer’s own email address</td>
<td data-label="Example">alex@example.test</td>
<td data-label="Modules"><details><summary>9 modules</summary>AUSGEZEICHNET.org<br>Google reviews<br>Shopauskunft<br>Shopper Approved Advanced<br>SHOPVOTE<br>Trusted Shops<br>Trustpilot<br>Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links</details></td></tr>
<tr data-contexts="notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 mb_newsletter base:mb_newsletter mb_newsletter_optin mb_newsletter_optin_coupon mb_newsletter_optin_customers notification_products base:notification_products notification_products_step1 notification_products_step2 notification_order_status base:notification_order_status payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3 coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step5 coupon_review base:coupon_review notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopperapproved_products_advanced base:shopperapproved_products_advanced shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 winback_advanced base:winback_advanced winback_advanced_step1">
<th scope="row"><code>[[$customers_language_id]]</code></th>
<td>Shop language ID</td>
<td data-label="Example">2</td>
<td data-label="Modules"><details><summary>18 modules</summary>Backorder updates<br>Birthday wishes<br>Cart reminder (Steps 1–3)<br>Coupon expiry<br>Customer anniversary<br>First order (Steps 1–3)<br>Newsletter (Prospect opt-in / Prospect confirmation / Customer opt-in)<br>Notification Backorder<br>Order status<br>Prepayment reminder<br>Product reviews<br>ReferralHoney coupons (Steps 1, 5)<br>Review Reward Coupon<br>Shipping delay notifications<br>Shopper Approved Product Survey Advanced<br>Store reviews<br>Unpaid invoices<br>Win back customers (Step 1)</details></td></tr>
<tr data-contexts="birthday base:birthday coupon_birthday base:coupon_birthday">
<th scope="row"><code>[[$date_of_birth]]</code></th>
<td>Birthday, usually day and month</td>
<td data-label="Example">14.06.</td>
<td data-label="Modules">Birthday greetings<br>Birthday wishes</td></tr>
<tr data-contexts="coupon_anniversary base:coupon_anniversary">
<th scope="row"><code>[[$date_of_registration]]</code></th>
<td>Account signup date</td>
<td data-label="Example">14.06.2023</td>
<td data-label="Modules">Customer anniversary</td></tr>
<tr data-contexts="coupon_anniversary base:coupon_anniversary">
<th scope="row"><code>[[$anniversary]]</code></th>
<td>Years since signup</td>
<td data-label="Example">3</td>
<td data-label="Modules">Customer anniversary</td></tr>
<tr data-contexts="coupon_anniversary base:coupon_anniversary">
<th scope="row"><code>[[$date_of_anniversary]]</code></th>
<td>Account anniversary, day and month</td>
<td data-label="Example">14.06.</td>
<td data-label="Modules">Customer anniversary</td></tr>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 googlereviews_advanced base:googlereviews_advanced coupon_review_idealo base:coupon_review_idealo idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 mb_newsletter base:mb_newsletter notification_products base:notification_products notification_products_step1 notification_products_step2 numinix_sc_review_reward base:numinix_sc_review_reward notification_order_status base:notification_order_status payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3 coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step2 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopauskunft_advanced base:shopauskunft_advanced coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved shopperapproved_advanced base:shopperapproved_advanced shopperapproved_products_advanced base:shopperapproved_products_advanced shopvote_advanced base:shopvote_advanced coupon_review_shoprating base:coupon_review_shoprating shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 shoprating base:shoprating trustedshops_advanced base:trustedshops_advanced trustpilot_advanced base:trustpilot_advanced trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$order_id]]</code></th>
<td>Shop order ID</td>
<td data-label="Example">1042</td>
<td data-label="Modules"><details><summary>30 modules</summary>AUSGEZEICHNET.org<br>Backorder updates<br>Google reviews<br>Idealo: Coupon for Reviews<br>idealo reviews<br>Newsletter (Module)<br>Notification Backorder<br>Numinix review rewards<br>Order status<br>Prepayment reminder<br>Product reviews<br>ReferralHoney coupons<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications<br>Shopauskunft<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Shopper Approved Advanced<br>Shopper Approved Product Survey Advanced<br>SHOPVOTE<br>Store review rewards<br>Store reviews<br>Store reviews (Simple)<br>Trusted Shops<br>Trustpilot<br>Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links<br>Unpaid invoices<br>Win back customers</details></td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>[[$orders_ids]]</code></th>
<td>Orders in one review invitation</td>
<td data-label="Example">1042,1047</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$orderNumber]]</code></th>
<td>Order number from the hosted connector</td>
<td data-label="Example">WEB-1042</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$customerNumber]]</code></th>
<td>Customer number from the hosted connector</td>
<td data-label="Example">K-381</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 googlereviews_advanced base:googlereviews_advanced idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 notification_products base:notification_products notification_products_step1 notification_products_step2 notification_order_status base:notification_order_status payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 coupon_referral_honey coupon_referral_honey_step1 reorder_advanced base:reorder_advanced notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopauskunft_advanced base:shopauskunft_advanced shopperapproved_advanced base:shopperapproved_advanced shopperapproved_products_advanced base:shopperapproved_products_advanced shopvote_advanced base:shopvote_advanced shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 shoprating base:shoprating trustedshops_advanced base:trustedshops_advanced trustpilot_advanced base:trustpilot_advanced trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$order_date]]</code></th>
<td>Order date in the module’s format</td>
<td data-label="Example">14 Jun 2026</td>
<td data-label="Modules"><details><summary>22 modules</summary>AUSGEZEICHNET.org<br>Backorder updates<br>Google reviews<br>idealo reviews<br>Notification Backorder<br>Order status<br>Prepayment reminder<br>ReferralHoney coupons (Step 1)<br>Reorder reminder<br>Shipping delay notifications<br>Shopauskunft<br>Shopper Approved Advanced<br>Shopper Approved Product Survey Advanced<br>SHOPVOTE<br>Store reviews<br>Store reviews (Simple)<br>Trusted Shops<br>Trustpilot<br>Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links<br>Unpaid invoices<br>Win back customers</details></td></tr>
<tr data-contexts="notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 notification_products base:notification_products notification_products_step1 notification_products_step2 reorder_advanced base:reorder_advanced notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopperapproved_products_advanced base:shopperapproved_products_advanced payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4">
<th scope="row"><code>[[$order_date_raw]]</code></th>
<td>Unformatted order date</td>
<td data-label="Example">2026-06-14 10:30:00</td>
<td data-label="Modules"><details><summary>6 modules</summary>Backorder updates<br>Notification Backorder<br>Reorder reminder<br>Shipping delay notifications<br>Shopper Approved Product Survey Advanced<br>Unpaid invoices (Steps 1–4)</details></td></tr>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 googlereviews_advanced base:googlereviews_advanced idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 notification_products base:notification_products notification_products_step1 notification_products_step2 notification_order_status base:notification_order_status payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 coupon_referral_honey coupon_referral_honey_step1 reorder_advanced base:reorder_advanced notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopauskunft_advanced base:shopauskunft_advanced shopperapproved_advanced base:shopperapproved_advanced shopperapproved_products_advanced base:shopperapproved_products_advanced shopvote_advanced base:shopvote_advanced shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 shoprating base:shoprating trustedshops_advanced base:trustedshops_advanced trustpilot_advanced base:trustpilot_advanced trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$status_date]]</code></th>
<td>Date of the triggering status change</td>
<td data-label="Example">15 Jun 2026</td>
<td data-label="Modules"><details><summary>22 modules</summary>AUSGEZEICHNET.org<br>Backorder updates<br>Google reviews<br>idealo reviews<br>Notification Backorder<br>Order status<br>Prepayment reminder<br>ReferralHoney coupons (Step 1)<br>Reorder reminder<br>Shipping delay notifications<br>Shopauskunft<br>Shopper Approved Advanced<br>Shopper Approved Product Survey Advanced<br>SHOPVOTE<br>Store reviews<br>Store reviews (Simple)<br>Trusted Shops<br>Trustpilot<br>Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links<br>Unpaid invoices<br>Win back customers</details></td></tr>
<tr data-contexts="notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 notification_products base:notification_products notification_products_step1 notification_products_step2 notification_order_status base:notification_order_status reorder_advanced base:reorder_advanced notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopperapproved_products_advanced base:shopperapproved_products_advanced payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5">
<th scope="row"><code>[[$status_date_raw]]</code></th>
<td>Unformatted status change date</td>
<td data-label="Example">2026-06-15 09:00:00</td>
<td data-label="Modules"><details><summary>7 modules</summary>Backorder updates<br>Notification Backorder<br>Order status<br>Reorder reminder<br>Shipping delay notifications<br>Shopper Approved Product Survey Advanced<br>Unpaid invoices</details></td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$ORDER_STATUS]]</code></th>
<td>Order status in the customer’s language</td>
<td data-label="Example">Shipped</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$order_status]]</code></th>
<td>Status that triggered the email</td>
<td data-label="Example">Shipped</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$status_name]]</code></th>
<td>Selected status label</td>
<td data-label="Example">Shipped</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$status_id]]</code></th>
<td>Numeric order status ID</td>
<td data-label="Example">3</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$ORDER_STATUS_DATE]]</code></th>
<td>Status change timestamp</td>
<td data-label="Example">2026-06-15 09:00:00</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$order_status_date]]</code></th>
<td>Status change timestamp</td>
<td data-label="Example">2026-06-15 09:00:00</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$payment_method]]</code></th>
<td>Order payment method</td>
<td data-label="Example">Invoice</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$comments]]</code></th>
<td>Comment on the status change</td>
<td data-label="Example">Parcel follows</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$orders_data.orders_id]]</code></th>
<td>Internal ID in the order record</td>
<td data-label="Example">1042</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5">
<th scope="row"><code>[[$orders_total.ot_total.text]]</code></th>
<td>Formatted order total</td>
<td data-label="Example">€34.90</td>
<td data-label="Modules">Prepayment reminder<br>Unpaid invoices</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5">
<th scope="row"><code>[[$orders_total.ot_total.title]]</code></th>
<td>Order total label</td>
<td data-label="Example">Total</td>
<td data-label="Modules">Prepayment reminder<br>Unpaid invoices</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5">
<th scope="row"><code>[[$orders_total.ot_subtotal.text]]</code></th>
<td>Formatted subtotal, if present</td>
<td data-label="Example">€30.00</td>
<td data-label="Modules">Prepayment reminder<br>Unpaid invoices</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5">
<th scope="row"><code>[[$orders_total.ot_subtotal.title]]</code></th>
<td>Subtotal label</td>
<td data-label="Example">Subtotal</td>
<td data-label="Modules">Prepayment reminder<br>Unpaid invoices</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5">
<th scope="row"><code>[[$orders_total.ot_shipping.text]]</code></th>
<td>Formatted shipping charge, if present</td>
<td data-label="Example">€4.90</td>
<td data-label="Modules">Prepayment reminder<br>Unpaid invoices</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5">
<th scope="row"><code>[[$orders_total.ot_shipping.title]]</code></th>
<td>Shipping charge label</td>
<td data-label="Example">Shipping</td>
<td data-label="Modules">Prepayment reminder<br>Unpaid invoices</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$tracking]]</code></th>
<td>Parcel tracking HTML from Gambio</td>
<td data-label="Example">DHL · 003404…</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$trackingData.0.service]]</code></th>
<td>First parcel’s carrier in Gambio</td>
<td data-label="Example">DHL</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$trackingData.0.code]]</code></th>
<td>First parcel’s tracking number</td>
<td data-label="Example">003404…</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="notification_order_status base:notification_order_status">
<th scope="row"><code>[[$trackingData.0.url]]</code></th>
<td>First parcel’s tracking link, if available</td>
<td data-label="Example">https://…/track/1042</td>
<td data-label="Modules">Order status</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4">
<th scope="row"><code>[[$cancellation_date]]</code></th>
<td>Planned cancellation date for prepayment</td>
<td data-label="Example">30 Jun 2026</td>
<td data-label="Modules">Prepayment reminder</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4">
<th scope="row"><code>[[$cancellation_date_raw]]</code></th>
<td>Unformatted cancellation date</td>
<td data-label="Example">2026-06-30</td>
<td data-label="Modules">Prepayment reminder</td></tr>
<tr data-contexts="payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4">
<th scope="row"><code>[[$cashing_date]]</code></th>
<td>Planned debt collection date</td>
<td data-label="Example">8 Jul 2026</td>
<td data-label="Modules">Unpaid invoices (Steps 1–4)</td></tr>
<tr data-contexts="payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4">
<th scope="row"><code>[[$cashing_date_raw]]</code></th>
<td>Unformatted debt collection date</td>
<td data-label="Example">2026-07-08</td>
<td data-label="Modules">Unpaid invoices (Steps 1–4)</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4">
<th scope="row"><code>[[$final_reminder_date]]</code></th>
<td>Planned final reminder date</td>
<td data-label="Example">1 Jul 2026</td>
<td data-label="Modules">Prepayment reminder<br>Unpaid invoices (Steps 1–4)</td></tr>
<tr data-contexts="payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4">
<th scope="row"><code>[[$final_reminder_date_raw]]</code></th>
<td>Unformatted final reminder date</td>
<td data-label="Example">2026-07-01</td>
<td data-label="Modules">Prepayment reminder<br>Unpaid invoices (Steps 1–4)</td></tr>
<tr data-contexts="abandoned_cart_advanced abandoned_cart_advanced_step4 nopurchase_advanced nopurchase_advanced_step4 winback_advanced winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$loop]]</code></th>
<td>Reminder repetition number</td>
<td data-label="Example">2</td>
<td data-label="Modules"><details><summary>3 modules</summary>Cart reminder (Step 4)<br>First order (Step 4)<br>Win back customers (Steps 2–4)</details></td></tr>
<tr data-contexts="abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire mb_newsletter base:mb_newsletter">
<th scope="row"><code>[[$reference_id]]</code></th>
<td>Module’s reference for this email</td>
<td data-label="Example">1042</td>
<td data-label="Modules"><details><summary>3 modules</summary>Cart reminder<br>Coupon expiry<br>Newsletter (Module)</details></td></tr>
<tr data-contexts="notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 mailchimp mailchimp_test notification_products base:notification_products notification_products_step1 notification_products_step2 payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3 reorder_advanced base:reorder_advanced notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopperapproved_products_advanced base:shopperapproved_products_advanced shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 trustpilot_advanced base:trustpilot_advanced payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[if $products]]…[[/if]]</code></th>
<td>Product rows for a loop or condition</td>
<td data-label="Example">2 items</td>
<td data-label="Modules"><details><summary>13 modules</summary>Backorder updates<br>idealo reviews<br>MailChimp Modules<br>Notification Backorder<br>Prepayment reminder<br>Product reviews<br>Reorder reminder<br>Shipping delay notifications<br>Shopper Approved Product Survey Advanced<br>Store reviews<br>Trustpilot<br>Unpaid invoices<br>Win back customers</details></td></tr>
<tr data-contexts="notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3 idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3 notification_products base:notification_products notification_products_step1 notification_products_step2 payment_inadvance_dunning base:payment_inadvance_dunning payment_inadvance_dunning_step1 payment_inadvance_dunning_step2 payment_inadvance_dunning_step3 payment_inadvance_dunning_step4 review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3 reorder_advanced base:reorder_advanced notification_shipping_delay base:notification_shipping_delay notification_shipping_delay_step1 notification_shipping_delay_step2 shopperapproved_products_advanced base:shopperapproved_products_advanced shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 payment_invoice_dunning base:payment_invoice_dunning payment_invoice_dunning_step1 payment_invoice_dunning_step2 payment_invoice_dunning_step3 payment_invoice_dunning_step4 payment_invoice_dunning_step5 winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$list_engine.productlist_responsive_columns_v2]]</code></th>
<td>Product cards in the installed layout</td>
<td data-label="Example">Espresso</td>
<td data-label="Modules"><details><summary>11 modules</summary>Backorder updates<br>idealo reviews<br>Notification Backorder<br>Prepayment reminder<br>Product reviews<br>Reorder reminder<br>Shipping delay notifications<br>Shopper Approved Product Survey Advanced<br>Store reviews<br>Unpaid invoices<br>Win back customers</details></td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>[[$list_engine.productlist_review_responsive_columns_v2]]</code></th>
<td>Product cards with review links</td>
<td data-label="Example">Review espresso</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="notification_backorder base:notification_backorder notification_backorder_step1 notification_backorder_step2 notification_backorder_step3">
<th scope="row"><code>[[$list_engine.productlist_backorder_responsive]]</code></th>
<td>Cards for backordered items</td>
<td data-label="Example">Paper filters</td>
<td data-label="Modules">Backorder updates</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].name}</code></th>
<td>Current product name</td>
<td data-label="Example">Espresso blend</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].products_id}</code></th>
<td>Current product ID</td>
<td data-label="Example">47</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].model}</code></th>
<td>Product model or SKU</td>
<td data-label="Example">ESP-250</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].link}</code></th>
<td>Product review form link</td>
<td data-label="Example">https://…/review/47</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].product_link}</code></th>
<td>Product page link</td>
<td data-label="Example">https://…/products/47</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].image_path}</code></th>
<td>Image URL for the Image Engine</td>
<td data-label="Example">…/espresso.jpg</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].image_src}</code></th>
<td>Image filename or relative path</td>
<td data-label="Example">espresso.jpg</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].image}</code></th>
<td>Shop’s product image HTML</td>
<td data-label="Example">&lt;img …&gt;</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="review_advanced base:review_advanced review_advanced_step1 review_advanced_step2 review_advanced_step3">
<th scope="row"><code>{$products[product].button}</code></th>
<td>Shop’s review button, if available</td>
<td data-label="Example">Write a review</td>
<td data-label="Modules">Product reviews</td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_code]]</code></th>
<td>Coupon code at checkout</td>
<td data-label="Example">COFFEE10</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3, 5)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step2 coupon_referral_honey_step3 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[if $coupon]]…[[/if]]</code></th>
<td>Coupon layouts. Referral step 2 supplies data</td>
<td data-label="Example">Coupon block</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1–3)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_amount]]</code></th>
<td>Formatted discount or percentage</td>
<td data-label="Example">10 %</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3, 5)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mailchimp mailchimp_test mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[if $coupon_data_array]]…[[/if]]</code></th>
<td>Coupon data with shop-specific keys</td>
<td data-label="Example">COFFEE10 (…)</td>
<td data-label="Modules"><details><summary>17 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>MailChimp Modules<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3, 5)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_name]]</code></th>
<td>Coupon name shown to customers</td>
<td data-label="Example">Coffee refill</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_description]]</code></th>
<td>Template coupon description and terms</td>
<td data-label="Example">Beans only</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_type]]</code></th>
<td>Discount type (S = free shipping in referrals)</td>
<td data-label="Example">S</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3, 5)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_expire_date]]</code></th>
<td>Formatted expiry date</td>
<td data-label="Example">30 Jun 2026</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3, 5)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_expire_date_raw]]</code></th>
<td>Unformatted expiry date</td>
<td data-label="Example">2026-06-30</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3, 5)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_expire_days]]</code></th>
<td>Days the coupon is valid</td>
<td data-label="Example">14</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3, 5)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_expire base:coupon_expire coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 coupon_referral_honey_step5 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$coupon_minimum_order]]</code></th>
<td>Minimum order value</td>
<td data-label="Example">€25.00</td>
<td data-label="Modules"><details><summary>16 modules</summary>Birthday wishes<br>Cart reminder<br>Coupon expiry<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3, 5)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_expire base:coupon_expire">
<th scope="row"><code>[[$coupon_expire_days_left_min]]</code></th>
<td>Minimum days left for a reminder</td>
<td data-label="Example">5</td>
<td data-label="Modules">Coupon expiry</td></tr>
<tr data-contexts="coupon_expire base:coupon_expire">
<th scope="row"><code>[[$coupon_expire_days_left_max]]</code></th>
<td>Upper limit for days left</td>
<td data-label="Example">8</td>
<td data-label="Modules">Coupon expiry</td></tr>
<tr data-contexts="coupon_birthday base:coupon_birthday abandoned_cart_advanced base:abandoned_cart_advanced abandoned_cart_advanced_step1 abandoned_cart_advanced_step2 abandoned_cart_advanced_step3 abandoned_cart_advanced_step4 coupon_anniversary base:coupon_anniversary nopurchase_advanced base:nopurchase_advanced nopurchase_advanced_step1 nopurchase_advanced_step2 nopurchase_advanced_step3 nopurchase_advanced_step4 coupon_review_idealo base:coupon_review_idealo mb_newsletter base:mb_newsletter mb_newsletter_optin_coupon mb_newsletter_optin_customers_coupon coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step3 reorder_advanced base:reorder_advanced coupon_review base:coupon_review notification_shipping_delay notification_shipping_delay_step1 coupon_review_shopauskunft base:coupon_review_shopauskunft coupon_review_shopperapproved base:coupon_review_shopperapproved coupon_review_shoprating base:coupon_review_shoprating create_account base:create_account winback_advanced base:winback_advanced winback_advanced_step1 winback_advanced_step2 winback_advanced_step3 winback_advanced_step4">
<th scope="row"><code>[[$template_coupon_id]]</code></th>
<td>Template coupon ID</td>
<td data-label="Example">17</td>
<td data-label="Modules"><details><summary>15 modules</summary>Birthday wishes<br>Cart reminder<br>Customer anniversary<br>First order<br>Idealo: Coupon for Reviews<br>Newsletter (Prospect confirmation / Customer confirmation)<br>ReferralHoney coupons (Steps 1, 3)<br>Reorder reminder<br>Review Reward Coupon<br>Shipping delay notifications (Step 1)<br>Shopauskunft rewards<br>Shopper Approved: Coupon for Reviews<br>Store review rewards<br>Welcome email<br>Win back customers</details></td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step2">
<th scope="row"><code>[[$coupon_id]]</code></th>
<td>Referral coupon ID</td>
<td data-label="Example">851</td>
<td data-label="Modules">ReferralHoney coupons (Step 2)</td></tr>
<tr data-contexts="coupon_referral_honey base:coupon_referral_honey">
<th scope="row"><code>[[$coupon_valid_id]]</code></th>
<td>Active referral coupon ID, if found</td>
<td data-label="Example">851</td>
<td data-label="Modules">ReferralHoney coupons (Module)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step5">
<th scope="row"><code>[[$coupon_remind_id]]</code></th>
<td>Referral coupon ID for this reminder</td>
<td data-label="Example">851</td>
<td data-label="Modules">ReferralHoney coupons (Step 5)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step3">
<th scope="row"><code>[[$invite_coupon_id]]</code></th>
<td>Invitation coupon ID for this redemption</td>
<td data-label="Example">851</td>
<td data-label="Modules">ReferralHoney coupons (Step 3)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step2">
<th scope="row"><code>[[$friend_coupon.coupon.coupon_expire_date]]</code></th>
<td>Friend’s coupon expiry date</td>
<td data-label="Example">2026-06-30</td>
<td data-label="Modules">ReferralHoney coupons (Step 2)</td></tr>
<tr data-contexts="coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step5">
<th scope="row"><code>[[$reward_coupon_data.1.coupon.coupon_type]]</code></th>
<td>Reward type for tier 1 (also 2 or 3)</td>
<td data-label="Example">S</td>
<td data-label="Modules">ReferralHoney coupons (Steps 1, 5)</td></tr>
<tr data-contexts="coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step5">
<th scope="row"><code>[[$reward_coupon_data.1.coupon_out.coupon_amount]]</code></th>
<td>Tier 1 discount, if set</td>
<td data-label="Example">€5.00</td>
<td data-label="Modules">ReferralHoney coupons (Steps 1, 5)</td></tr>
<tr data-contexts="coupon_referral_honey base:coupon_referral_honey coupon_referral_honey_step1 coupon_referral_honey_step2 coupon_referral_honey_step5">
<th scope="row"><code>[[$sharepage]]</code></th>
<td>Personal referral link</td>
<td data-label="Example">https://…/refer/…</td>
<td data-label="Modules">ReferralHoney coupons (Steps 1, 2, 5)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step3">
<th scope="row"><code>[[$redeem_count]]</code></th>
<td>Redemptions for this referral</td>
<td data-label="Example">2</td>
<td data-label="Modules">ReferralHoney coupons (Step 3)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step2">
<th scope="row"><code>[[$redeem_customer_id]]</code></th>
<td>Redeeming customer’s account ID</td>
<td data-label="Example">492</td>
<td data-label="Modules">ReferralHoney coupons (Step 2)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step2">
<th scope="row"><code>[[$redeem_customer_firstname]]</code></th>
<td>Redeeming customer’s first name</td>
<td data-label="Example">Sam</td>
<td data-label="Modules">ReferralHoney coupons (Step 2)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step2">
<th scope="row"><code>[[$redeem_customer_lastname]]</code></th>
<td>Redeeming customer’s last name</td>
<td data-label="Example">König</td>
<td data-label="Modules">ReferralHoney coupons (Step 2)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step2">
<th scope="row"><code>[[$redeem_order_id]]</code></th>
<td>Order ID for the redemption</td>
<td data-label="Example">1047</td>
<td data-label="Modules">ReferralHoney coupons (Step 2)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step2">
<th scope="row"><code>[[$redeem_order_date]]</code></th>
<td>Order date for the redemption</td>
<td data-label="Example">16 Jun 2026</td>
<td data-label="Modules">ReferralHoney coupons (Step 2)</td></tr>
<tr data-contexts="coupon_referral_honey coupon_referral_honey_step2">
<th scope="row"><code>[[$redeem_status_date]]</code></th>
<td>Qualifying order status change date</td>
<td data-label="Example">17 Jun 2026</td>
<td data-label="Modules">ReferralHoney coupons (Step 2)</td></tr>
<tr data-contexts="numinix_sc_balance_reminder base:numinix_sc_balance_reminder numinix_sc_review_reward base:numinix_sc_review_reward">
<th scope="row"><code>[[$account_balance]]</code></th>
<td>Store credit balance</td>
<td data-label="Example">€8.00</td>
<td data-label="Modules">Numinix balance reminder<br>Numinix review rewards</td></tr>
<tr data-contexts="numinix_sc_review_reward base:numinix_sc_review_reward">
<th scope="row"><code>[[$account_balance_new]]</code></th>
<td>Balance after the review reward</td>
<td data-label="Example">€13.00</td>
<td data-label="Modules">Numinix review rewards</td></tr>
<tr data-contexts="numinix_sc_review_reward base:numinix_sc_review_reward">
<th scope="row"><code>[[$reward_amount]]</code></th>
<td>Credit earned for the review</td>
<td data-label="Example">€5.00</td>
<td data-label="Modules">Numinix review rewards</td></tr>
<tr data-contexts="shoprating_advanced base:shoprating_advanced shoprating_advanced_step1 shoprating_advanced_step2 shoprating_advanced_step3 shoprating base:shoprating">
<th scope="row"><code>[[$votelink]]</code></th>
<td>Store review link</td>
<td data-label="Example">https://…/rate</td>
<td data-label="Modules">Store reviews<br>Store reviews (Simple)</td></tr>
<tr data-contexts="ausgezeichnet_advanced base:ausgezeichnet_advanced">
<th scope="row"><code>[[$ausgezeichnet_invite_link]]</code></th>
<td>AUSGEZEICHNET.org invitation link</td>
<td data-label="Example">https://…/invite/…</td>
<td data-label="Modules">AUSGEZEICHNET.org</td></tr>
<tr data-contexts="googlereviews_advanced base:googlereviews_advanced">
<th scope="row"><code>[[$googlereviews_url]]</code></th>
<td>Google review link</td>
<td data-label="Example">https://…/google/…</td>
<td data-label="Modules">Google reviews</td></tr>
<tr data-contexts="idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3">
<th scope="row"><code>[[$idealo_dealer_id]]</code></th>
<td>idealo merchant ID</td>
<td data-label="Example">12345</td>
<td data-label="Modules">idealo reviews</td></tr>
<tr data-contexts="idealo_advanced base:idealo_advanced idealo_advanced_step1 idealo_advanced_step2 idealo_advanced_step3">
<th scope="row"><code>[[$idealo_url]]</code></th>
<td>idealo review link</td>
<td data-label="Example">https://…/idealo/…</td>
<td data-label="Modules">idealo reviews</td></tr>
<tr data-contexts="shopauskunft_advanced base:shopauskunft_advanced">
<th scope="row"><code>[[$shopauskunft_url]]</code></th>
<td>Shopauskunft review link</td>
<td data-label="Example">https://…/shopauskunft/…</td>
<td data-label="Modules">Shopauskunft</td></tr>
<tr data-contexts="shopvote_advanced base:shopvote_advanced">
<th scope="row"><code>[[$shopvote_url]]</code></th>
<td>SHOPVOTE review link</td>
<td data-label="Example">https://…/shopvote/…</td>
<td data-label="Modules">SHOPVOTE</td></tr>
<tr data-contexts="trustedshops_advanced base:trustedshops_advanced">
<th scope="row"><code>[[$ts_invite_link]]</code></th>
<td>Trusted Shops invitation link</td>
<td data-label="Example">https://…/invite/…</td>
<td data-label="Modules">Trusted Shops</td></tr>
<tr data-contexts="trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul">
<th scope="row"><code>[[$tp_invite_link]]</code></th>
<td>Trustpilot invitation link</td>
<td data-label="Example">https://…/evaluate/…</td>
<td data-label="Modules">Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links</td></tr>
<tr data-contexts="trustpilot_advanced_bgl base:trustpilot_advanced_bgl trustpilot_advanced_ul base:trustpilot_advanced_ul">
<th scope="row"><code>[[$tp_invite_params]]</code></th>
<td>Trustpilot URL parameters</td>
<td data-label="Example">?a=1042&amp;b=…</td>
<td data-label="Modules">Trustpilot Advanced - Direct Invite with Business Generated Links<br>Trustpilot unique links</td></tr>
<tr data-contexts="shopperapproved_advanced base:shopperapproved_advanced">
<th scope="row"><code>[[$sa_invite_link]]</code></th>
<td>Shopper Approved store review link</td>
<td data-label="Example">https://…/store/…</td>
<td data-label="Modules">Shopper Approved Advanced</td></tr>
<tr data-contexts="shopperapproved_advanced base:shopperapproved_advanced">
<th scope="row"><code>[[$sa_invite_parameter_value]]</code></th>
<td>Encoded store review parameter</td>
<td data-label="Example">MTA0Mg…</td>
<td data-label="Modules">Shopper Approved Advanced</td></tr>
<tr data-contexts="shopperapproved_products_advanced base:shopperapproved_products_advanced">
<th scope="row"><code>[[$sa_invite_products_link]]</code></th>
<td>Shopper Approved product review link</td>
<td data-label="Example">https://…/product/…</td>
<td data-label="Modules">Shopper Approved Product Survey Advanced</td></tr>
<tr data-contexts="shopperapproved_products_advanced base:shopperapproved_products_advanced">
<th scope="row"><code>[[$sa_invite_products_parameter_value]]</code></th>
<td>Encoded product review parameter</td>
<td data-label="Example">MTA0Mg…</td>
<td data-label="Modules">Shopper Approved Product Survey Advanced</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$senderName]]</code></th>
<td>Trustpilot sender name</td>
<td data-label="Example">Café Uno</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$senderEmail]]</code></th>
<td>Trustpilot sender address</td>
<td data-label="Example">service@example.test</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$replyTo]]</code></th>
<td>Trustpilot reply address</td>
<td data-label="Example">service@example.test</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$preferredSendTime]]</code></th>
<td>Requested send time with time zone</td>
<td data-label="Example">2026-06-18T10:00:00+02:00</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$locale]]</code></th>
<td>Trustpilot language and region</td>
<td data-label="Example">de-DE</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[if $addProductsData]]…[[/if]]</code></th>
<td>Whether Trustpilot receives product data</td>
<td data-label="Example">true</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$productsData.0.sku]]</code></th>
<td>First Trustpilot product’s SKU</td>
<td data-label="Example">ESP-250</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$productsData.0.name]]</code></th>
<td>First Trustpilot product’s name</td>
<td data-label="Example">Espresso blend</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$productsData.0.productUrl]]</code></th>
<td>First product’s shop link</td>
<td data-label="Example">https://…/espresso</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="trustpilot_advanced base:trustpilot_advanced">
<th scope="row"><code>[[$productsData.0.imageUrl]]</code></th>
<td>First product’s image URL, if available</td>
<td data-label="Example">…/espresso.jpg</td>
<td data-label="Modules">Trustpilot</td></tr>
<tr data-contexts="mb_newsletter mb_newsletter_optin mb_newsletter_optin_customers">
<th scope="row"><code>[[$optin_url]]</code></th>
<td>Personal signup confirmation link</td>
<td data-label="Example">https://…/confirm/…</td>
<td data-label="Modules">Newsletter (Prospect opt-in / Customer opt-in)</td></tr>
<tr data-contexts="mb_newsletter base:mb_newsletter">
<th scope="row"><code>[[$survey_id]]</code></th>
<td>Newsletter survey ID</td>
<td data-label="Example">12</td>
<td data-label="Modules">Newsletter (Module)</td></tr>
<tr data-contexts="mb_newsletter base:mb_newsletter">
<th scope="row"><code>[[$survey_token]]</code></th>
<td>Personal survey access code</td>
<td data-label="Example">sample-381</td>
<td data-label="Modules">Newsletter (Module)</td></tr>
<tr data-contexts="mb_newsletter base:mb_newsletter">
<th scope="row"><code>[[$survey_url]]</code></th>
<td>Personal survey link</td>
<td data-label="Example">https://…/start/…</td>
<td data-label="Modules">Newsletter (Module)</td></tr>
<tr data-contexts="mailbeez_check base:mailbeez_check">
<th scope="row"><code>[[$check_result_html]]</code></th>
<td>Update check result for HTML email</td>
<td data-label="Example">Update available</td>
<td data-label="Modules">Update check</td></tr>
<tr data-contexts="mailbeez_check base:mailbeez_check">
<th scope="row"><code>[[$check_result_txt]]</code></th>
<td>Update check result as plain text</td>
<td data-label="Example">Update available</td>
<td data-label="Modules">Update check</td></tr>
<tr data-contexts="mailbeez_feedback base:mailbeez_feedback">
<th scope="row"><code>[[$modules]]</code></th>
<td>Installed module versions</td>
<td data-label="Example">review_advanced 5.5</td>
<td data-label="Modules">MailBeez Feedback</td></tr>
<tr data-contexts="mailbeez_feedback base:mailbeez_feedback mailbeez_check base:mailbeez_check">
<th scope="row"><code>[[$number_of_emails]]</code></th>
<td>Email count from the diagnostic module</td>
<td data-label="Example">42</td>
<td data-label="Modules">MailBeez Feedback<br>Update check</td></tr>
<tr data-contexts="mailbeez_feedback base:mailbeez_feedback">
<th scope="row"><code>[[$platform]]</code></th>
<td>Shop system and version</td>
<td data-label="Example">modified 3.0.2</td>
<td data-label="Modules">MailBeez Feedback</td></tr>
<tr data-contexts="mailbeez_feedback base:mailbeez_feedback mailbeez_check base:mailbeez_check">
<th scope="row"><code>[[$msg]]</code></th>
<td>Diagnostic module message</td>
<td data-label="Example">Test shop</td>
<td data-label="Modules">MailBeez Feedback<br>Update check</td></tr>
</tbody></table>
