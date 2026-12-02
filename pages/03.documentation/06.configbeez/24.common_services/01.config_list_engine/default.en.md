---
title: 'List Engine'
module_subtitle: "Configure the grids used to present product lists in emails"
slug: config_list_engine
routes:
    default: /documentation/configbeez/config_list_engine
    
date: 18-10-2012
published: true
publish_date: 18-10-2012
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
    name: kelly
metadata:
    author: kelly
---

[doc-callout type="note" title="Earlier MailBeez versions"]
These settings control the product grid in the older template system. To see which product data a V5 email can display, check the [template field reference](/content/template-fields). [Legacy reference](/legacy).
[/doc-callout]

<span id="display-product-images-in"></span>Change the number of product images and columns in an email’s product grid. The installed module must use the List Engine, and its product-list template must support those settings.

Try a grid with a long product name and with fewer products than a full row. Both cases help you judge whether the chosen column count is readable.

Preview an order with several products after changing either value. If the grid stays the same, check the product-list template the campaign uses.
