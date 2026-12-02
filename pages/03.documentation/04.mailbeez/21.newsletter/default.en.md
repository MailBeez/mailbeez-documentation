---
# http://learn.getgrav.org/content/headers
title: "Newsletter"
module_subtitle: "Prepare, test and schedule a mailing for a selected audience"
slug: newsletter
routes:
    aliases:
        - /documentation/mailbeez/mb_newsletter
# menu: Newsletter Advanced
date: 11-08-2011
published: true
publish_date: 11-08-2011
# unpublish_date: 11-08-2011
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
    tag: [pro,coupon]
module:
    code: 'mb_newsletter'
    category: [mailbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/icon_32.png'
    pro: 'pro'
    cert: 'true'
    price: '179 EUR'
    title_en: 'Newsletter Advanced'
    teaser_en: 'The Newsletter Module for MailBeez, with Segmentation, Coupons and more'
    title_de: 'Newsletter Profi'
    teaser_de: 'Das Newsletter Module für MailBeez, mit Segmentierung, Gutscheinen und mehr'
    author: 'MailBeez.com'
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

A newsletter reaches subscribers on a date you choose. You need the Newsletter module and permission to email the recipients. Send a test email before scheduling.

[doc-example]
Your spring collection launches on Friday. You can write the invitation today and have MailBeez send it when the collection opens. You’ll need the Newsletter module and subscribers you have permission to email. Before scheduling, send yourself a test and follow the collection link from your inbox.
[/doc-example]

## Prepare a newsletter

1. Open **Campaigns → Newsletter → New Newsletter**.
2. In **Audience**, choose the recipients. In **Template**, choose a starting layout. If you started with an audience or a template, the wizard can skip that step.
3. In **Details**, review the sending time and optional coupon. Continue to **Confirmation** and open the email for editing.
4. Check the sender, subject, links and content. Review the recipients and schedule before activating the mailing.

For a scheduled newsletter, check the sending day in the [Calendar](/calendar). After the send, look up that mailing under [Reports → MailBeez → Flows & newsletters](/mailbeez-results/flows-newsletters).

For a mailing that starts with a prospect list, follow [Plan a newsletter for Friday](/tutorials-and-recipes/plan-a-newsletter).

For the whole sequence, follow [Plan a newsletter and understand its results](/tutorials-and-recipes/newsletter-learning-path).

## Coupon settings

A newsletter item inherits the coupon from its collection. Select a different template on the item to change the offer. Preview the item to see its code and validity. Ordinary opt-in confirmations have no coupon. The opt-in reward emails use their own coupon settings.
