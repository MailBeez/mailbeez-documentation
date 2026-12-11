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

Register a test account in your shop and check that the next automatic run picks it up. Simulation mode keeps the welcome email away from real customers.

## Check the first run

[doc-steps]
[doc-step]
**Turn on simulation**

Choose **Simulation** in the upper right. In [Simulation Mode](/configbeez/config_simulation), allow scheduled simulations. To get a copy of the email, enable simulation copies and enter your test inbox.
[/doc-step]
[doc-step]
**Register a test account**

Open your storefront and register with an email address you control that has no account yet. Note the time.
[/doc-step]
[doc-step]
**Wait for the next run**

With the delay from [step 2](/quickstart/step-2-choose-your-mailbeez) set to 0 days, the account qualifies on the next automatic run within the flow’s sending window.
[/doc-step]
[doc-step]
**Find the account in the results**

Open the simulation results for **Welcome email**. Your test address should be among the selected recipients. If you enabled copies, read the email in your test inbox.
[/doc-step]
[/doc-steps]

## If the address is missing

1. Check that an automatic run took place after you registered. For a self-hosted shop, [Automatic processing](/configbeez/automatic-processing) explains what starts a run.
2. Compare the registration time with the delay and the maximum account age in the [welcome flow](/mailbeez/create_account).

## Good to know

- Your shop may send its own account confirmation when you register. That email doesn’t come from MailBeez.
- If you chose a longer delay, check the first run after the delay has passed.
