---
# http://learn.getgrav.org/content/headers
title: MailBeez Analytics Advanced
module_subtitle: "Trace a change in the earlier reports to the email or module behind it"
slug: report_analytics_advanced
date: 22-11-2016
published: true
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
    tag: [pro]
module:
    code: 'report_analytics_advanced'
    category: [reportbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
    pro: 'pro'
    cert: 'true'
author:
    name: Stan

---

[doc-callout type="note" title="Earlier MailBeez versions"]
To compare sends, opens and clicks in V5, open [Email performance](/mailbeez-results/email-performance). [Browse the legacy reference](/legacy).
[/doc-callout]

Orders picked up after a mailing. Which of them does the report attribute to that campaign? Find the email or module behind a change in the historical report. Choose the dates first, then inspect a narrower selection. The chart shows orders attributed to email activity.

An attributed order is an order the report linked to email activity. To compare two campaigns, use the same dates and the same interpretation of that link for both.

## Date Picker

Choose a preset or a custom period from a single day to all available records. Keep that period selected when comparing modules.

![Date Picker](analytics.date.picker.png?lightbox)

## Beez-O-Graph

Compare daily sends, recorded opens, clicks, linked orders and opt-outs. Select a module or message to narrow the chart. Open a matching entry in Customer Insight to inspect the message or order.

![Beez-O-Graph](analytics.dashboard.png?lightbox)

## Leaderboard

Check which content ranks highest for the selected measure and filters. Changing the period or module can change the ranking.

![Leaderboard](analytics.leaderboard.png?lightbox)

## Detail Reports

<span id="detail-reports-filtering"></span>Select a chart segment to filter the report. Select it again to remove the filter. Compare sends, opens, mobile opens, clicks or orders for the email type and dates you need.

![Detail Reports](analytics.detail.reports.png?lightbox)

## Refresh

Refresh the individual graph or dashboard when you need its latest recorded figures.
