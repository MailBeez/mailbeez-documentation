---
# http://learn.getgrav.org/content/headers
title: Zen Cart 2.x
slug: basic-installation-zen-cart-2-x
# menu: Zen Cart 1.5.x
date: 17-06-2024
published: true
publish_date: 17-06-2024
# unpublish_date: 01-02-2012
template: docs
installation_platform: comp_zencart
# theme: false
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [ftp]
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

Use the installation package for Zen Cart 2.x.

[plugin:content-inject](/content_blocks/download_installer)

1. Copy `catalog/admin/mailbeez.php` from the package into your shop’s admin directory.
2. Copy the `mailhive` folder and `mailhive.php` from `catalog` to the shop root, alongside `index.php`.
3. Merge the contents of `extra_files/extra_zencart/zencart_2.x/admin` into the shop’s admin directory.
4. Sign in to the Zen Cart admin, open **Tools → MailBeez** and choose **Install**.

## Rewrite rules

In the shop’s `.htaccess`, add this condition immediately before the rule that sends all remaining requests to Zen Cart’s `index.php`.

```apache
RewriteCond %{REQUEST_URI} !^/mailhive [NC]
```

Follow the steps in the installer. Once installation finishes, open MailBeez in your shop administration.
