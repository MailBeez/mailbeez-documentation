---
# http://learn.getgrav.org/content/headers
title: "Konfiguration"
slug: configbeez
# menu: ConfigBeez
date: 17-02-2011
published: true
publish_date: 17-02-2011
# unpublish_date: 17-02-2011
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

## Die passende Einstellung finden

Ob du Absenderadressen einrichtest oder den Versandzeitpunkt prüfen möchtest: Die hier beschriebenen Einstellungen gelten für alle unterstützten Shopsysteme. Nutzt du ein gehostetes MailBeez-Konto, wende dich für Änderungen an [MailBeez Services](https://www.mailbeez.de/uber/kontakt).

Betreibst du MailBeez auf deinem eigenen Server, öffne vor dem ersten Kampagnentest **System → Konfiguration**. Prüfe den Absender, den Versanddienst und die Adresse für Simulationen. Eine Änderung hier kann mehrere Kampagnen betreffen.

Landet eine Testnachricht im falschen Postfach, prüfe den Versandmodus. Kommt sie mit einem ungewohnten Absendernamen an, sieh dir die Absenderadresse und das zugehörige Profil an.

Prüfe auch, ob die automatische Verarbeitung läuft. Welche Einstellungen du siehst, hängt von deinen Rechten und den installierten Modulen ab. Einen externen Dienst bindest du unter [Erweiterungen](/extensions) an.

## Anleitungen

### Allgemein

[doc-grid columns="2"]
[doc-link-card href="/de/configbeez/config_queen" title="Grundeinstellungen" new-tab="false" /]
[doc-link-card href="/de/configbeez/automatische-verarbeitung" title="Automatische Verarbeitung" new-tab="false" /]
[doc-link-card href="/de/configbeez/erscheinungsbild" title="Erscheinungsbild" new-tab="false" /]
[doc-link-card href="/de/configbeez/config_cloudbeez" title="CloudLoader & Lizenzen" new-tab="false" /]
[doc-link-card href="/de/configbeez/config_mcp" title="KI-Zugriff (MCP)" description="Demnächst verfügbar" new-tab="false" /]
[/doc-grid]

### E-Mail-Versand

[doc-grid columns="2"]
[doc-link-card href="/de/configbeez/absenderadressen" title="Absenderadressen" new-tab="false" /]
[doc-link-card href="/de/configbeez/config_email_engine" title="Versandmethode" new-tab="false" /]
[doc-link-card href="/de/configbeez/config_template_engine" title="E-Mail-Vorlagen" new-tab="false" /]
[/doc-grid]

### Auswertung & Tracking

[doc-grid columns="2"]
[doc-link-card href="/de/configbeez/tracking-codes" title="Tracking-Codes" new-tab="false" /]
[doc-link-card href="/de/configbeez/config_analytics" title="Öffnungs- & Klick-Tracking" new-tab="false" /]
[/doc-grid]

### Datenschutz & Compliance

[doc-grid columns="2"]
[doc-link-card href="/de/configbeez/config_gdpr_export" title="DSGVO-Datenexport" new-tab="false" /]
[doc-link-card href="/de/configbeez/config_spamcompliance_advanced" title="Anti-Spam & Einwilligung" new-tab="false" /]
[/doc-grid]

### System

[doc-grid columns="2"]
[doc-link-card href="/de/configbeez/config_process_control" title="Prozesskonfiguration" new-tab="false" /]
[doc-link-card href="/de/configbeez/config_simulation" title="Simulationsmodus" new-tab="false" /]
[doc-link-card href="/de/configbeez/common_services/config_coupon_engine" title="Gutschein-Engine" new-tab="false" /]
[doc-link-card href="/de/configbeez/vorschau-testdaten" title="Vorschau- & Testdaten" new-tab="false" /]
[doc-link-card href="/de/configbeez/config_api" title="API-Zugang" new-tab="false" /]
[doc-link-card href="/de/configbeez/sprachzuordnung" title="Sprache & Zuordnung" new-tab="false" /]
[/doc-grid]
