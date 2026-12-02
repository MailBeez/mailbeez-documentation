---
# http://learn.getgrav.org/content/headers
title: "Sending method"
module_subtitle: "Connect a delivery service and verify the sender with a test email"
slug: config_email_engine
routes:
    aliases:
        - /documentation/installation/config_queen/email-engine-configuration
        - /documentation/installation/config/config_email_engine

# menu: Email Engine Configuration
date: 26-03-2012
published: true
publish_date: 26-03-2012
# unpublish_date: 26-03-2012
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
    tag: [core]
# added collection selector

author:
    name: admin
metadata:
    author: admin
#      description: Your page description goes here
#      keywords: HTML, CSS, XML, JavaScript
#      robots: noindex, nofollow
#      og:
#          title: The Rock
#          type: video.movie
#          url: http://www.imdb.com/title/tt0117500/
#          image: http://ia.media-imdb.com/images/rock.jpg
#  cache_enable: false
#  last_modified: true
---

Open **System → Configuration → Sending method** to choose the delivery route. Choose **Shop** to use the shop’s existing mail function, **SMTP** to connect your own provider, or **MailBeez.Email** for delivery updates in MailBeez. For help choosing, [compare the three sending methods](/basics/email-delivery#compare-methods).

- **Gambio archive.** With **Shop**, Gambio saves each MailBeez email in its `emails` table.
  You can [bypass the archive](/basics/email-delivery#how-gambio-archives-email) with **SMTP** or **MailBeez.Email**.
- **One-click unsubscribe.** Choose **SMTP** or **MailBeez.Email** so inboxes such as Gmail can show an unsubscribe button.
  [Check the unsubscribe headers in a newsletter](/basics/email-delivery#let-readers-unsubscribe-f).

With **SMTP** or **MailBeez.Email**, save the connection details from your provider, then choose **Check Connection**. With **MailBeez.Email**, open **Domain checks** to see the DNS settings for your account.

For any method, choose **Send test email…** and send to a mailbox you can open. Check the visible sender and reply once to see where customer replies arrive. You can also [check authentication on the test message](/basics/email-delivery#check-message).

<span id="settings-to-check"></span>

## Set thresholds for failed sends

- **Failure rate in 1 hour**<br>
  The default threshold is 5%. The check requires at least three failures in the hour.
- **Failure rate in 24 hours**<br>
  The default threshold is 2%. The check requires at least three failures in the 24-hour period.
