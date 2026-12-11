---
title: "Email performance"
slug: email-performance
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

Email performance shows how many emails MailBeez sent and how recipients responded. The report has three tabs: **Overview**, **Sending & results** and **Send timing**.

## Overview

1. Open **Reports → MailBeez → Email performance → Overview**.
2. Select a period that includes the send.
3. In **Beez-O-Graph**, compare sends, opens and clicks with the previous period.

The **clicked** figure is clicks divided by opens. In this 90-day example, 1,115 clicks ÷ 17,181 opens = 6.5%.

[doc-image src="opens-clicks-en.jpg" alt="Beez-O-Graph with 17,181 opens, 1,115 clicks and a 6.5% click rate" /]

<span id="sending-results"></span>

## Sending & results

| Figure | How it’s calculated |
| --- | --- |
| **Delivery rate (calculated)** | Emails without a hard or soft bounce ÷ all sends |
| **Open rate** | Opened emails ÷ calculated deliveries |
| **Click rate** | Clicked emails ÷ opened emails |
| **Hard bounce rate** | Permanently rejected emails ÷ all sends |
| **Soft bounce rate** | Temporarily refused emails ÷ all sends |

**Good to know**

- “Delivered” means not bounced. It doesn’t confirm the email reached the inbox rather than spam.
- A click also counts as an open. Some email apps load images automatically, which can raise the open rate.
- If the hard bounce rate rises, check [email delivery](/basics/email-delivery).

<span id="send-timing"></span>

## Send timing

**Send timing** helps you choose when to send. It looks at the first open or click within seven days, in your shop’s time zone.

| View | What it shows |
| --- | --- |
| **Send time** | How emails performed by the weekday and time they were sent. Choose **Recorded open rate**, **Unique click rate** or **Attributed order rate**. |
| **Response delay** | How long recipients took to open or click. |
| **Open & click times** | When recipients open and click, by weekday and time of day. |

[doc-example]
Your Friday newsletter goes out at 6:00, but **Open & click times** shows most clicks arrive between 18:00 and 21:00. Send the next edition at 17:00. Then compare the **Unique click rate** of both windows in **Send time**.
[/doc-example]

A send window with only a few emails can look good by chance. Check the number of delivered emails before changing your schedule.

## Next steps

- To see which campaign caused a change, open [Flows & newsletters](/mailbeez-results/flows-newsletters).
- To investigate a drop in clicks, follow [Find out why newsletter clicks fell](/tutorials-and-recipes/investigate-newsletter-clicks).

Practice this in the Academy: [Read the numbers behind the percentage](https://academy.mailbeez.com/en/courses/compare-newsletter-results/compare-two-sends).
