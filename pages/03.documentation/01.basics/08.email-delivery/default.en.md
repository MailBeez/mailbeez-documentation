---
title: "How email delivery works"
slug: email-delivery
template: docs
visible: false
taxonomy:
    category: [docs]
    tag: [SPF, DKIM, DMARC, Gmail, Yahoo, SMTP, ESP, MailBeez.Email, delivery events, sender authentication, hard bounce, soft bounce]
---

Your coffee shop sends Alex a reminder to reorder espresso. When Alex asks where it went, the first question is who handled the email after MailBeez sent it. Your sending method determines where you can look for the answer.

<span id="compare-methods"></span>

## Choose a sending method

An email service provider (ESP) sends email on your behalf. SMTP is the protocol used to hand a message to a mail server. A shop can already use SMTP behind the scenes. In MailBeez, **Shop** and **SMTP** tell you whose connection settings are used.

| Method | Connection | Delivery feedback |
| --- | --- | --- |
| **Shop** | Existing shop mail function | Shop or host mail log |
| **SMTP** | Your provider’s SMTP server and login | Provider log or bounce mailbox |
| **MailBeez.Email** | Your service account | **Updates** and **Bounces** in MailBeez V5 |

If your order confirmations already arrive reliably, **Shop** lets you use that same route. Choose **SMTP** when you want MailBeez to use its own provider login. If your support team needs to trace a reminder without leaving MailBeez, choose **MailBeez.Email**.

If you manage your own installation, open [Sending method](/configbeez/config_email_engine) to set up the connection. For a hosted MailBeez account, MailBeez Services manages these settings. **MailBeez.Email V4** is an older connection. The integrated ESP events require the current **MailBeez.Email** method.

### What MailBeez.Email handles

If your coffee newsletter outgrows your shop host’s sending limit,
MailBeez.Email gives it a separate route. MailBeez sends through EU-based
mail servers reserved for verified MailBeez customers. The service monitors
delivery and processes bounces automatically. If Alex’s address stops
accepting email, your support team can look up the reported reason under
**Bounces**.

MailBeez helps you set up SPF, DKIM and DMARC for your sender domain.
Whoever manages your domain publishes the DNS records. You can request a
quote for your shop on the [MailBeez.Email service page](https://www.mailbeez.com/mailbeez-email).

## Authenticate your sending domain

Alex sees a message from `hello@coffee.example`. The receiving server can check who sent it using records published in DNS. Three checks answer different questions.

- **SPF · Is this server allowed to send?**<br>
  The receiver looks up the domain used for the technical return address (the envelope sender) and checks whether it authorizes the sending server’s IP address. That domain can differ from the address Alex sees.
- **DKIM · Is the signature valid?**<br>
  The sending service signs parts of the message. The receiver uses the signing domain’s public key in DNS to verify the signature. Changing signed content in transit can break it.
- **DMARC · Does a verified domain match the From address?**<br>
  DMARC passes when either SPF or DKIM passes **and** its domain aligns with the visible From domain. Under relaxed alignment, a subdomain such as `bounce.coffee.example` can align with `coffee.example`. Strict alignment requires an exact match.

Suppose your provider uses its own return domain. SPF can pass for that domain while DKIM passes for `coffee.example`. Alex’s server can still report `dmarc=pass` because the DKIM signature aligns with the From address. If both checks pass only for the provider’s unrelated domain, ask the provider how to enable DKIM signing for your shop domain.

The domain owner also publishes a policy for messages that fail DMARC. **none** requests monitoring, **quarantine** asks the receiver to treat the message as suspicious, and **reject** asks it to refuse the message. A reporting address in the DMARC record (`rua`) tells receivers where to send aggregate reports. Before tightening a policy, review reports for every service that sends as your domain, including your shop and support mailbox. The receiving service decides where an accepted message goes.

### When do Gmail and Yahoo require DMARC?

Both providers require every sender to authenticate with at least SPF or
DKIM. For **bulk senders**, they require **both SPF and DKIM**, plus a
published DMARC policy. You can start with `p=none`. Your messages still
need to pass DMARC through a domain aligned with the visible From address.
[Gmail sender guidelines](https://support.google.com/mail/answer/81126?hl=en) · [Yahoo sender requirements](https://senders.yahooinc.com/best-practices/)

**![](gmail.png?width=20&height=20&classes=installation-platform-icon) Gmail**<br>
Google counts messages from the same primary domain, including subdomains.
If your shop sends 2,500 order updates and 2,500 newsletters to **personal
Gmail accounts** in 24 hours, both count. Google sets the threshold at
roughly 5,000 messages in 24 hours. Once you qualify, you keep bulk-sender
status on quieter days too. [How Google counts senders](https://support.google.com/mail/answer/14229414?hl=en)

**![](yahoo.png?width=20&height=20&classes=installation-platform-icon) Yahoo**<br>
Yahoo applies its bulk-sender rules to senders with significant volume and
does not publish a numeric cutoff. If you regularly send newsletters to
Yahoo addresses, set up DMARC before your next large campaign.
[How Yahoo defines a bulk sender](https://senders.yahooinc.com/faqs/)

<span id="check-message"></span>

### Check one message from your shop

1. For **MailBeez.Email**, open **Domain checks** under **Sending method**. Give your DNS administrator the hostnames and values shown for your account. The check looks for a DMARC record directly on the connected domain. A policy inherited from its parent can still apply. For **Shop** or **SMTP**, get the DNS settings from the service that actually sends the email.
2. Send a test to a mailbox you can open. View the original message or full headers and find the receiving service’s `Authentication-Results`. Look for `spf=`, `dkim=` and `dmarc=`. If DMARC failed, compare the domains shown for `smtp.mailfrom` and `header.d` with `header.from`.
3. Check where the message landed and reply to it. This tests the route to **that mailbox** and the address that receives customer replies.

For the protocol details, see [SPF (RFC 7208)](https://www.rfc-editor.org/info/rfc7208/), [DKIM (RFC 6376)](https://www.rfc-editor.org/info/rfc6376/) and [DMARC (RFC 9989)](https://www.rfc-editor.org/info/rfc9989/).

<span id="delivery-events"></span>

## Read delivery events

MailBeez hands the reminder to the sending service. The service attempts delivery and can report the receiving server’s response. These reports are **ESP events**. To explore the examples in the app, open **System → Sending & status → Email delivery → Understand delivery**. Choose **Delivery journey** or **Improve deliverability**.

| Example in the app | What it means for this email |
| --- | --- |
| **Accepted** | The receiving server took the email. Inbox placement is still unknown. Ask Alex to search for the sender and check spam or mailbox rules. |
| **Delayed** | The receiving server asked the sender to try later. Wait for the next update. MailBeez.Email retries delivery. |
| **Rejected** | The receiving server refused the message. Read its reason. A sender-policy rejection calls for a different fix than an invalid address. |
| **Hard bounce** | Delivery failed permanently, for example because the address does not exist. Check the address with the customer before using it again. |
| **Soft bounce** | Delivery failed temporarily, for example because the mailbox is full. Check for a later result before sending another copy. |
| **No response** | The sender waited for a reply and timed out. Acceptance is unknown. Look for a later update or ask the sending service to trace the message. |

You may also see **Queued** before a delivery attempt, or a **Complaint** or **Unsubscribe** afterwards. A complaint or unsubscribe is a reason to stop marketing to that address. Opens and clicks are separate engagement signals.

To investigate Alex’s actual reminder, find the address and send date under [Sending & status](/sending-status). Start with the send time and any handoff error. If the handoff succeeded, look for the latest provider update to see how far the message got.
