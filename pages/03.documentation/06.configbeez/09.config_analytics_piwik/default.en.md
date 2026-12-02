---
title: "Matomo (Piwik) Tracking"
module_subtitle: "Identify visits from campaign emails in Matomo or Piwik"
slug: config_analytics_piwik_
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
    tag: [core]
# added collection selector

author:
    name: admin
metadata:
    author: admin
---

In Matomo, the campaign name and keyword identify the mailing that brought a visitor to your shop. Both values appear in the destination URL of the email link.

1. Open **System → Configuration → Tracking Codes** and check the installed provider settings.
2. Send yourself a test email and open a shop link. Look for `pk_campaign` and `pk_kwd` in the destination URL. The first carries the campaign name, the second the keyword. Use those values when looking up the visit in Matomo.
3. Follow the link and check the campaign in Matomo (Piwik). To inspect events recorded by MailBeez itself, see [Open & Click Tracking](/configbeez/config_analytics).
