---
title: "Zen Cart 2.x"
slug: basic-installation-zen-cart-2-x
template: docs
installation_platform: comp_zencart
visible: true
published: true
taxonomy:
    migration_status: done
    category: [docs]
    tag: [ftp]
---

Verwende das Installationspaket für Zen Cart 2.x.

[plugin:content-inject](/content_blocks/download_installer)

1. Kopiere `catalog/admin/mailbeez.php` aus dem Paket in das Adminverzeichnis deines Shops.
2. Kopiere den Ordner `mailhive` und die Datei `mailhive.php` aus `catalog` in das Hauptverzeichnis deines Shops. Dort liegt auch die Datei `index.php`.
3. Übernimm den Inhalt von `extra_files/extra_zencart/zencart_2.x/admin` in das Adminverzeichnis.
4. Melde dich in der Zen-Cart-Administration an. Öffne **Tools → MailBeez** und wähle **Install**.

## Weiterleitungen

Füge in der `.htaccess` des Shops diese Bedingung unmittelbar vor der Regel ein, die alle übrigen Anfragen an die Zen-Cart-`index.php` weiterleitet.

```apache
RewriteCond %{REQUEST_URI} !^/mailhive [NC]
```

Folge den Schritten im Installationsprogramm. Öffne anschließend MailBeez in deiner Shopverwaltung.
