---
# http://learn.getgrav.org/content/headers
title: Updating the MailBeez Core System
slug: updates
routes:
  default: /documentation/updates
  aliases:
    - /documentation/installation/config
  
menu: Updates
published: true
template: docs
# theme: false
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    category: docs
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

On MailBeez.io, MailBeez keeps the Core system up to date for you.

If MailBeez runs on your shop server, available updates are offered automatically in the MailBeez administration. <span id="update-using-ftp"></span>You start the update there without needing FTP access.

## Update from a notification

Before starting, record the installed version. Save a separate copy of any changes you made to Core files, since the updater can replace those files.

1. <span id="update-after-receiving-no"></span>Open the available updates menu in MailBeez and choose **Update Core**.
2. The tool checks the server, downloads the package and checks that it can write every required file. Resolve any permission errors before continuing.
3. Let the updater back up `/mailhive` and write the new files. Return to the administration and check the installed version.


## Start the updater manually

<span id="update-manually"></span>On the shop’s MailBeez admin URL, set the query parameter `cloudloader_mode=update_core`. For example, open `https://shop.example/admin/mailbeez.php?cloudloader_mode=update_core` and follow the same checks.
