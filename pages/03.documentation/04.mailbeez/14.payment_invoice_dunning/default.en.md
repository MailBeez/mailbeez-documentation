---
title: "Unpaid invoices"
module_subtitle: "Follow up on unpaid invoices"
slug: payment_invoice_dunning
date: 28-06-2011
published: true
publish_date: 28-06-2011
template: docs
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category:
        - docs
    tag:
        - pro
        - "Follow up on unpaid invoices"
module:
    plans_position: after_guide
    code: payment_invoice_dunning
    category:
        - mailbeez
    compatiblity:
        - comp_osc
        - comp_cre
        - comp_digi
        - comp_zencart
        - comp_xtc
        - comp_xtcm2        
        - comp_gambio
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/2011/06/payment_inadvance_dunning.png'
    pro: pro
    cert: 'true'
    price: '139 EUR'
    title_en: 'Payment Invoice Dunning'
    teaser_en: 'Waiting for Invoice Payments? Automatize payment dunning.'
    title_de: 'Mahnwesen Rechnungen'
    teaser_de: 'Mahnablauf für unbezahlte Rechnungen'
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

MailBeez reminds customers about outstanding invoices. The order status in your shop determines which invoices qualify. Record incoming payments before the next run.

[doc-example]
A café ordered two cases of filters on account. The filters have arrived, but your shop still shows an open invoice. MailBeez can send a reminder with the invoice reference, amount and payment details. Give the café a way to reply in case their bookkeeper has already made the transfer.
[/doc-example]

## Set up the flow

Open **Campaigns → Automations → MailBeez Flows → Follow up on unpaid invoices**, then choose [doc-options-icon /] **Options → Configure**.

[doc-steps]
[doc-step]
**Choose the unpaid orders**

Select your outstanding invoice status under **Order Status for Unpaid Invoices**. Check an unpaid invoice and a settled one side by side. Recording payment should move the settled order out of the statuses used for reminders.
[/doc-step]
[doc-step]
**Set the first and later waits**

- **First reminder: waiting period**<br>
  Days after the change to the trigger status, in line with your payment terms.
- **Wait before email 2**<br>
  Counted from the first reminder, for example seven days for one more week.

Review the status assigned at each reminder stage.
[/doc-step]
[doc-step]
**Check who receives an escalation**

If you use the debt collection stage, agree these settings with the colleague who handles overdue invoices:

- **Debt collection notice: waiting period**
- **Order Status for Debt Collection**<br>
  MailBeez sets this status when the fourth email goes out.
- **Debt Collection Notification Email**<br>
  Receives the final notification.

Check recipient and content in a test shop before you switch it on.
[/doc-step]
[/doc-steps]

If the buyer must pay before you dispatch the goods, [Remind buyers to pay in advance](/mailbeez/payment_inadvance_dunning) covers that process.
