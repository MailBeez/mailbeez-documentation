---
title: "Automatic processing"
module_subtitle: "Schedule regular processing for a self-hosted MailBeez installation"
slug: automatic-processing
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

MailBeez needs a trigger to start processing and send emails that are due. On a self-hosted shop, use a hosting cron job or the **Send on shop visits** add-on. MailBeez Services starts processing for hosted accounts.

## Set up a hosting cron job

Open **System → Configuration → Automatic processing**. A cron job starts processing even when nobody visits your shop.

1. Open **Hosting cronjobs** and find **Cronjob URL**. Use the URL provided for this shop. It contains the token that lets the scheduler start processing.
2. In your hosting panel, schedule a recurring HTTP GET request to that URL. Choose an interval your host supports and that falls within your modules’ sending windows.
3. After the first scheduled run, check [Sending & status](/sending-status) for the messages you expected. A completed run can have no sends if no recipient qualified.

## Use shop visits as the trigger

Open **System → Extensions** and find **Send on shop visits** under **Sending and scheduling**. Open the add-on’s configuration and set the minimum interval between runs. Once that interval has elapsed, the next shop visit can start processing. If nobody visits, processing waits for the next visit. [Set up sending on shop visits](/configbeez/config_cron_simple)

To restrict days or hours for one flow, open [Schedule sending by module](/configbeez/config_cron_advanced).
