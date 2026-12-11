---
title: "Trusted Shops"
module_subtitle: "Import reviews from Trusted Shops"
slug: config_trustedshops_rss_importer
routes:
    default: /documentation/configbeez/config_trustedshops_rss_importer
date: 26-10-2011
published: true
publish_date: 26-10-2011
template: docs
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category:
        - docs
    tag: ["pro", "Import reviews from Trusted Shops"]
module:
    code: config_trustedshops_rss_importer
    category:
        - configbeez
    compatiblity:
        - comp_osc
        - comp_cre
        - comp_digi
        - comp_zencart
        - comp_xtc
        - comp_xtcm2        
        - comp_gambio
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/icon_328.png'
    pro: pro
    cert: 'true'
    price: '159 EUR'
    title_en: 'Trustedshops Integration Suite'
    teaser_en: 'Integrate your valuable Trustpilot Ratings in MailBeez Campaigs and your Storefront (SEO)'
    title_de: 'Trustedshops Integration Suite'
    teaser_de: 'Integrieren Sie Ihre wertvollen Bewertungen in MailBeez Kampagnen und den Shop (SEO)'
    author: MailBeez.com
author:
    name: admin
metadata:
    author: admin
---

The Trusted Shops ID selects the profile that supplies reviews for your shop. Use a recent review from that profile to check the connection.

## Connect the matching Trusted Shops profile

Open **System → Extensions → External services** and select **Import reviews from Trusted Shops**.

[doc-steps]

[doc-step]
**Select the storefront**

Enter your shop’s identifier under **Trusted Shops ID**. Save and choose **Test feed**. Compare the returned shop and a recent review with your Trusted Shops profile before using the reviews in emails.
[/doc-step]

[doc-step]
**Set a useful refresh interval**

- **Review cache duration (minutes)**<br>
  How long MailBeez reuses a download. The next request after that fetches the feed again.
- **Maximum imported reviews**<br>
  A legacy setting. It doesn’t guarantee a particular count.

The number of reviews shown also depends on the feed and the display settings.
[/doc-step]

[/doc-steps]

To send invitations to buyers, open the [Trusted Shops flow](/mailbeez/trustedshops_advanced).
