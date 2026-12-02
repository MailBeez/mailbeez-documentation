---
title: Ordner Struktur
slug: ordner-struktur
visible: false
taxonomy:
    category: docs
---

[doc-callout type="note" title="Frühere MailBeez-Versionen"]
[Zur Referenz für ältere Versionen](/legacy).
[/doc-callout]

In einer älteren Shopinstallation liegen die MailBeez-Dateien unter `mailhive/`.

Geht es um eine einzelne Kampagne, öffne zuerst ihren Modulordner. Betrifft eine Änderung mehrere Module, schaue unter `common/` nach.

| Verzeichnis | Inhalt |
| --- | --- |
| <span id="common"></span>`common/` | Dateien, die mehrere Module gemeinsam nutzen. |
| <span id="common-template-c"></span>`common/templates_c/` | Erzeugte Smarty- und Anwendungscaches. Ändere für ein anderes Layout die Quellvorlage. |
| <span id="configbeez"></span>`configbeez/` | Konfigurationsmodule. Sichtbare Module erscheinen im Konfigurationsregister. |
| <span id="dashboardbeez"></span>`dashboardbeez/` | Widgets, die nach der Installation im früheren Dashboard zur Verfügung stehen. |
| <span id="filterbeez"></span>`filterbeez/` | Filter und Hilfsmodule für Empfängerauswahl und Nachrichteninhalt. |
| <span id="gui-deprecated"></span>`gui/` | Frühere Oberflächendateien für den Abmeldedialog. |
| <span id="images"></span>`images/` | Gemeinsame Bilder, etwa das Logo im E-Mail-Kopfbereich. |
| <span id="includes"></span>`includes/` | Integrationsdateien, die Shop oder Administration einbinden. |
| <span id="install"></span>`install/` | Installationsdateien für Shops auf Basis von xt:Commerce. |
| <span id="mailbeez"></span>`mailbeez/` | Kampagnenmodule für die frühere Modulverwaltung. |
| <span id="reportbeez"></span>`reportbeez/` | Module für die früheren Berichte. |
