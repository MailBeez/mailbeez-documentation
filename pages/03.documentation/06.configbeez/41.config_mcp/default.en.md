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

Your roastery is adding a decaf espresso. Which customers might appreciate hearing about it? You’d like to tell customers who used
to buy from you and haven’t ordered in a while. With **AI Access (MCP)**,
you’ll be able to prepare that email in a connected assistant such as
ChatGPT or Claude. The Model Context Protocol (MCP) lets the assistant
look up information in your shop and save a draft in MailBeez with the
permissions you grant it.

## Prepare a newsletter for past buyers

> How many newsletter subscribers placed their last order at least 60 days
> ago? Show me the count and the criteria you used.

The audience preview counts matching contacts. You can change the cutoff to
90 days and compare the two results. Individual email addresses stay out of
the preview. Ask the assistant to save the selection as an audience once
an administrator approves it. You can also use an existing audience from
[Lists and Segments](/contacts/lists-segments).

> Draft an email about our new decaf espresso for that audience. Use the
> Coffee Club campaign. Show me the subject line and the preview text
> customers will see in their inbox.

Here, Coffee Club is a campaign you’ve already created in MailBeez.
The assistant saves an inactive newsletter. In **Campaigns → Newsletter**,
you can open the preview and read the subject line, preview text and message
together. Creating the draft won’t send an email.
[Prepare a newsletter](/mailbeez/newsletter)

## What could you ask?

- **“Which three Flows had the highest click rate in the last 30 days?”**<br>
  Ask for the number of emails sent alongside each rate so you can tell
  whether a result comes from 20 emails or 2,000.
  [Flows & newsletters](/mailbeez-results/flows-newsletters)
- **“Could a first-time shopper with a saved cart get two reminders?”**<br>
  If your cart reminder and first-order invitation are both active, the
  assistant can flag settings that could put the same shopper in both
  Flows. You can then review the rules that decide who receives each email.
  [Cart reminder](/mailbeez/abandoned_cart_advanced)

## Who controls access?

Under **System → Configuration → AI Access (MCP) → AI connections**,
you’ll choose permissions for each connected workspace. Analytics access
is enough to compare click rates. The audience preview and newsletter
draft require permission to create drafts.

To save a new audience or activate a newsletter through the assistant,
the connection also needs permission to apply changes. A MailBeez
administrator must approve the exact version being applied. You can
revoke access at any time by disabling the connection.
