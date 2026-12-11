---
# http://learn.getgrav.org/content/headers
title: "Email feedback"
module_subtitle: "Ask for feedback on emails"
slug: config_email_rate
routes:
    aliases:
        - /documentation/installation/config/config_email_rate
published: true
template: docs
# theme: false
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: review
    category: [docs]
    tag: [pro, "Ask for feedback on emails"]
module:
    code: 'config_email_rate'
    category: [configbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
    pro: 'pro'

author:
    name: admin
metadata:
    author: admin
---

A feedback link lets recipients tell you what they thought of an email. Their responses can help you judge whether the content and timing suited them.

## Ask about the email itself

Open **System → Extensions → Add-ons → Feedback and analytics**. If the configuration module is listed, select **Ask for feedback on emails**.

The helper **Email feedback link** supplies the positive and negative links to the template. Depending on which modules are installed or visible, the helper may be the only row you see.

[doc-steps]

[doc-step]
**Add the question to the reminder**

Place the two feedback links right below a question about this email. If the same email also asks for a product review, give that its own link, so the customer knows whether they’re rating the product or the email.
[/doc-step]

[doc-step]
**Check both choices**

Send two test messages to your own address. Open the positive link in one and the negative link in the other, and check where each leads. If you use **Custom feedback URL (optional)**, the custom address needs a matching server rewrite rule. Check that the feedback page opens from the message.
[/doc-step]

[/doc-steps]
