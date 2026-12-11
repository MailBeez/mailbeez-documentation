---
# http://learn.getgrav.org/content/headers
title: "Gutschein-Engine"
module_subtitle: "Persönliche Gutscheincodes aus einer gemeinsamen Gutscheinvorlage erzeugen"
slug: config_coupon_engine
routes:
    default: /dokumentation/configbeez/config_coupon_engine
    aliases:
        - /dokumentation/configbeez/gutschein-generator
        
# menu: Gutschein Generator
date: 10-04-2012
published: true
publish_date: 10-04-2012
# unpublish_date: 10-04-2012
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
    tag: [pro,coupon]
module:
    code: 'pro'
    category: [pro]
    compatiblity: [comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]   
    pro: 'pro'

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

Die Gutschein-Engine erzeugt für jeden Empfänger einen persönlichen Code. Zwei Einstellungen greifen ineinander:

| Wo | Was du festlegst |
| --- | --- |
| [Gutscheinvorlage](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) | Rabatt und Einschränkungen |
| Kampagnenschritt, etwa im Geburtstags-Flow | Wie lange der Code gilt |

## Vorlage wählen

1. Öffne **System → Konfiguration** und wähle **Gutschein-Engine**.
2. Wähle eine Vorlage, die dein Gutscheinsystem unterstützt. Prüfe Rabatt, Einschränkungen und Gültigkeit.
3. Ausgestellte Codes findest du unter **Inhalte → Gutscheine → Generierte**.

## Gutscheinbedingungen beschreiben

1. Öffne die Vorlage unter **Inhalte → Gutscheine → Vorlagen**.
2. Gilt das Angebot nur für Kaffeebohnen, wähle diese Artikel aus und trage unter **Beschreibung** „Nur für Kaffeebohnen gültig“ ein. Gibt es eine Beschreibung je Sprache, fülle jede Sprache aus, in der du verschickst.

Jeder aus der Vorlage erzeugte Code übernimmt diese Beschreibung. Wie du sie neben dem Code anzeigst, steht unter [Gutschein läuft ab](/mailbeez/coupon_expire).

## Persönlichen Gutschein testen

1. Nutze eine Vorlage wie `template_birthday` und lege die Gültigkeit im Kampagnenschritt fest, zum Beispiel 14 Tage ab Versand.
2. Starte eine Simulation und prüfe Wert und Ablaufdatum mit deiner Testadresse.

## Gut zu wissen

- Eine Simulation kann einen echten, einlösbaren Code erzeugen.
- Sind in deinem Shop schon viele Codes vergeben, erleichtert eine größere Codelänge die Erzeugung eines eindeutigen Codes.
