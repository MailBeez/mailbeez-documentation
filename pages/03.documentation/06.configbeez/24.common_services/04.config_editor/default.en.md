---
title: 'Editor and Image Engine'
module_subtitle: "Configure image sources and cache settings for the earlier visual editor"
slug: config_editor
routes:
    default: /documentation/configbeez/config_editor
date: 06-04-2017
published: true
publish_date: 24-03-2014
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
    tag: [pro]
module:
    code: 'pro'
    category: [pro]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]   
    pro: 'pro'       
author:
    name: admin
metadata:
    author: admin
---

[doc-callout type="note" title="Earlier MailBeez versions"]
To change the shared email layout in V5, open [Main Templates](/content/main-templates). [Browse the legacy reference](/legacy).
[/doc-callout]

If a photo is missing in the older visual editor, check which image folder it uses. You can also set where it caches generated files and which screen widths to use for previews. These settings apply to the modules that share the editor.

An original image and a generated preview serve different purposes. Identify the source folder before cleaning up or changing any directory used for cached images.

- **Root for image browser**<br>
  Enter a path relative to the shop root. An empty path exposes the shop’s image folders to the picker. Set a narrower path if editors only need campaign images.
- **Root for image cache**<br>
  Enter the cache path relative to the shop root. The engine can rebuild the cache and moves it when the setting changes. Keep the former directory and its `.htaccess` so image URLs in emails already sent still work.
- **Mobile Editor width settings**<br>
  Choose three preview widths, for example 320, 480 and 600 pixels. Use widths supported by the template.

## Insert a placeholder

Place the cursor in a text field and choose **Insert placeholder…**. Search by name or filter by group. Select a result to insert it at the cursor or replace the selected text. You can use the picker in both visual and source mode.

For a product review email, choose **Products and lists** and open **View loop example** under `products`. Selecting the product list inserts a loop that writes each product name. Save the field and preview the email to see the result. The [placeholder reference](/content/template-fields) lists the fields available to each module and sending step.
