---
# http://learn.getgrav.org/content/headers
title: "Check automatic processing"
slug: step-3-set-forget
# menu: "Step 3: Set & Forget"
date: 27-05-2010
published: true
publish_date: 27-05-2010
# unpublish_date: 27-05-2010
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
    tag: []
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

In [step 2](/quickstart/step-2-choose-your-mailbeez), you set up the welcome email for new customers. Now register a test account in your shop. On the next automatic run, MailBeez should select the new account and prepare the welcome email in simulation mode.

## Check the first run

[doc-steps]
[doc-step]
**Prepare the automatic run**

Choose **Simulation** in the upper right. Allow scheduled simulations in [Simulation Mode settings](/configbeez/config_simulation). To read the finished welcome email, enable simulation copies and enter your test inbox.
[/doc-step]
[doc-step]
**Register a customer account**

Visit your storefront as a new customer would. Register with an email address you control that has no existing shop account. Note the address and registration time. Registration alone triggers the welcome flow.
[/doc-step]
[doc-step]
**Wait for the scheduled run**

With the registration delay set to 0 days, the account qualifies on the next automatic run within the flow’s sending window. If you chose a longer delay, check the first run after that delay has passed.
[/doc-step]
[doc-step]
**Find the test account in the results**

After the run, open the simulation results for **Welcome email**. Finding the test account’s address among the selected recipients confirms that MailBeez picked up the registration. If you enabled copies, open the welcome email in the simulation inbox and check the greeting and text. Your shop may send its own account confirmation as soon as you register.
[/doc-step]
[/doc-steps]

If the address is missing, first check whether an automatic run took place after registration. For a self-hosted shop, [Automatic processing](/configbeez/automatic-processing) explains what starts the run. If it ran, compare the registration time with the delay and maximum account age in the [welcome flow](/mailbeez/create_account).
