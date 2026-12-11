---
# http://learn.getgrav.org/content/headers
title: "Invoice numbers"
module_subtitle: "Include invoice numbers in emails"
slug: filter_add_invoicenumber_xtcm
date: 19-06-2017
published: true
publish_date: 19-06-2017
template: docs
# theme: false
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro, "Include invoice numbers in emails"]
module:
    code: 'filter_add_invoicenumber_xtcm'
    category: [filterbeez]
    compatiblity: [comp_xtcm2]
    pro: 'pro'
    cert: 'true'      


---

If your shop’s invoice number module is active, you can include the invoice number and date in order emails. Customers can then match the message to their invoice.

## Match the email to the issued invoice

Open **System → Extensions → Add-ons → Customer data and content** and select **Include invoice numbers in emails**.

Use `$data.order.invoice_number` for the number and `$data.order.invoice_date` for the date in the template. The shop creates the invoice. This add-on reads its details for the order.

Compare a test message for an invoiced order with the actual document. Check the record before referring the buyer to that invoice.

| You see | Because |
| --- | --- |
| A sample number | It’s a template preview. |
| `n/a` | The order record is missing. |
| Nothing | The order hasn’t been invoiced yet. |
