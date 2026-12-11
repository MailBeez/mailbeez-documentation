---
title: "Signup Confirmation"
slug: signup-confirmation
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

New subscribers get an email with a confirmation link (double opt-in, DOI). Prospects and existing customers can get different messages. Test each route with your own address.

1. Open **Contacts → Signup Confirmation** and start at **Signup Form**.
2. Under **DOI Email**, open **Prospects** or **Customers** and check the message with the confirmation link.
3. Follow the link in a test email to the **DOI Confirm Page**. If you send a confirmation email or a coupon afterward, check that too.
4. Repeat for the other route if your shop uses both. The **DOI Quick Guide** on the page shows how the steps fit together.

## Signup form

Add a newsletter form where shoppers are likely to subscribe, such as your footer or a newsletter page. Tell visitors what they’ll get, for example “a monthly email about our newest roasts”.

**You need:** the signup form integration (Advanced Module) and support for newsletter subscribers.

1. In **Contacts → Signup Confirmation**, find **Signup Form**.
2. Open the signup trigger menu and choose **Integration code**.
3. Under **Site signup integration**, copy the JavaScript for your shop. Paste it into the storefront page where you want the form to appear.
4. Submit the form with a test address and follow the confirmation link. Try both the prospect and customer paths if your shop uses both.

By default, the script adds a floating button that opens the form. Both prospects and existing customers can use it.

### Install the script on your storefront

| Shop | Where to paste the script |
| --- | --- |
| Gambio | **Shopeinstellungen → SEO → Trackingcode → Tracking-Code (Body)**. Then clear the page cache. |
| modified eCommerce | A new file `includes/extra/application_bottom/20_sitebeez.php`, outside any PHP tags |
| Other websites | The page template, or a tag manager |

### Use your own signup button

In the copied script, change the value of `w` from `"button_float"` to `"custom_code"`. Add the `data-sitebeez-trigger` attribute to the button that should open the form.

[codesh lang="html" title="Custom signup button" wrap="true"]
<button type="button" data-sitebeez-trigger="custom_code">Subscribe to the newsletter</button>
[/codesh]

### Style the floating button

Add the CSS to your shop theme. In Gambio, open **Darstellung → Template Einstellungen → Style Edit**, choose **Theme bearbeiten**, then open **SCSS/CSS bearbeiten** from the extended menu.

This example places the button near the bottom-left corner and sets its colors before and after the visitor opens the form.

[codesh lang="css" title="Floating signup button" wrap="true"]
div.stbz_container {
    left: 100px !important;
    right: auto !important;
    bottom: 100px !important;
}

.stbz_button {
    background-color: #b31b1b !important;
}

.stbz_button.stbz_displayed {
    background-color: #555 !important;
}
[/codesh]

## Link directly to the signup form

Use your shop’s full HTTPS URL for `mailhive.php`, including any shop subdirectory. You can optionally prefill an address with `email` and pass existing topic IDs as a comma-separated list in `topics`.

[codesh lang="text" title="Direct signup links" wrap="true"]
https://shop.example/mailhive.php?m=mb_newsletter&ma=signup
https://shop.example/mailhive.php?m=mb_newsletter&ma=signup&email=reader%40example.com
https://shop.example/mailhive.php?m=mb_newsletter&ma=signup&topics=3,9
[/codesh]

Find the IDs under **Contacts → Topics**. After a successful signup, use the assigned topic to segment a mailing, for example to send the content promised on the signup page. The signup still goes through double opt-in.

## Customize the signup page and translations

If you have filesystem access to the newsletter module, you can override the Smarty template. GambioCloud does not provide this option.

1. In `ext/mailhive/mailbeez/mb_newsletter/views/signup/templates/`, copy `default_signup.tpl.html` to `signup.tpl.html` and edit the copy.
2. To override the text, copy the language file from `views/signup/languages/` within the module, for example `english.conf` to `english.myconf`. Edit the copy.
3. In `signup.tpl.html`, change the language loader to `{config_load file="$language.myconf" section="signup"}`. Add a matching `.myconf` file for each language this template serves, then open the form in each language to check the text.

## Tutorial

[Connect a newsletter signup form](/tutorials/newsletter-signup-form)

Practice this in the Academy: [Test newsletter signup as a shopper](https://academy.mailbeez.com/en/courses/test-newsletter-signup).
