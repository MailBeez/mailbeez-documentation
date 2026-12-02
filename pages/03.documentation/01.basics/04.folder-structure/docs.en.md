---
title: Folder Structure
visible: false
taxonomy:
    category: docs
---

In a self-hosted shop, the MailBeez files are in the `mailhive/` directory. These subdirectories group the files by task.

| Directory | What it contains |
| --- | --- |
| <span id="common"></span>`common/` | Shared files used by several modules. |
| <span id="common-template-c"></span>`common/templates_c/` | Generated Smarty and application cache files. Edit the source template when changing a layout. |
| <span id="configbeez"></span>`configbeez/` | Configuration modules. Visible modules appear in the configuration tab. |
| <span id="filterbeez"></span>`filterbeez/` | Filters and helpers for selecting recipients and changing email content. |
| <span id="images"></span>`images/` | Shared images, such as a logo in an email header. |
| <span id="includes"></span>`includes/` | Integration files loaded by the shop or its administration. |
| <span id="install"></span>`install/` | Installation files used by shops based on xt:Commerce. |
| <span id="mailbeez"></span>`mailbeez/` | Campaign modules. |
