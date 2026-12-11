---
title: "AI Access (MCP)"
slug: config_mcp
module_subtitle: "Coming soon"
coming_soon: true
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

Planned AI access through the Model Context Protocol (MCP) will let a connected assistant such as ChatGPT or Claude work with the MailBeez data you share. With the appropriate permissions, the assistant can check an audience and prepare a newsletter draft.

[doc-example]
Your roastery is introducing a decaf espresso. You want to tell subscribers whose last order was at least 60 days ago.
[/doc-example]

## Prepare a newsletter for past buyers

> How many newsletter subscribers placed their last order at least 60 days
> ago? Show me the count and the criteria you used.

The assistant shows a count, without individual addresses. You can change the cutoff to 90 days and compare. Once an administrator approves, the assistant can save the selection as an audience. You can also use an existing audience from [Lists and Segments](/contacts/lists-segments).

> Draft an email about our new decaf espresso for that audience. Use the
> Coffee Club campaign. Show me the subject line and the preview text
> customers will see in their inbox.

The assistant saves an inactive newsletter in your existing Coffee Club campaign. No email is sent. Check subject, preview text and message in **Campaigns → Newsletter**. See [Prepare a newsletter](/mailbeez/newsletter).

## What could you ask?

- **“Which three Flows had the highest click rate in the last 30 days?”**<br>
  Ask for the number of emails sent too, so you can tell whether a rate comes from 20 emails or 2,000. See [Flows & newsletters](/mailbeez-results/flows-newsletters).
- **“Could a first-time shopper with a saved cart get two reminders?”**<br>
  The assistant can flag settings that put the same shopper in both the [cart reminder](/mailbeez/abandoned_cart_advanced) and the first-order invitation.

## Who controls access?

Set permissions per connected workspace under **System → Configuration → AI Access (MCP) → AI connections**.

| To let the assistant… | It needs |
| --- | --- |
| Compare click rates | Analytics access |
| Preview an audience or draft a newsletter | Permission to create drafts |
| Save an audience or activate a newsletter | Permission to apply changes, plus an administrator’s approval of the exact version |

Disable the connection to revoke access at any time.
