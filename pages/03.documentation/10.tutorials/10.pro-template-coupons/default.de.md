---
# http://learn.getgrav.org/content/headers
title: "Gutscheinvorlage erstellen"
slug: erstellen-von-vorlagen-gutscheinen
original_v4: true
published: true
template: tutorial

visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro]
---

<span id="personalisierte-gutscheine"></span>Die Gutschein-Engine von MailBeez V5 erstellt aus einer Gutscheinvorlage für jeden Empfänger einen eigenen Code. In der Vorlage legst du fest, welchen Rabatt der Code gewährt, wie lange er gilt und unter welchen Bedingungen er eingelöst werden kann. Dein Shop braucht dafür ein unterstütztes Gutscheinsystem.

Nenne das Ablaufdatum in der E-Mail, damit der Kunde weiß, bis wann er seinen Code einlösen kann. Mit der [Gutscheinablauf-Erinnerung](/mailbeez/coupon_expire) erinnert MailBeez ihn kurz vor Ablauf per E-Mail daran. Welche Einlösegrenzen du festlegen kannst, etwa eine Einlösung pro Code, hängt vom Gutscheinsystem deines Shops ab.

## Gutscheinvorlage in einer E-Mail verwenden

1. Öffne **Inhalte → Gutscheine → Vorlagen** und wähle **Neue Vorlage**. Lege Rabatt, Gültigkeit und Einlösebedingungen fest.
2. <span id="zuordnen-des-vorlagen-gutscheines"></span>Wähle die Vorlage für den E-Mail-Schritt, der den Gutschein anbieten soll. Fehlt der Gutschein im Entwurf, füge im E-Mail-Editor einen Gutscheinblock ein.
3. Prüfe in der Vorschau, ob Code und Ablaufdatum gut zu finden sind.

## Einlösungen nachvollziehen

Unter **Inhalte → Gutscheine → Generierte** findest du die ausgestellten Codes. Suche nach dem Code aus der E-Mail, um die Daten des einzelnen Gutscheins zu prüfen. Wenn dein Shopsystem Einlösungen erfasst, kannst du nachvollziehen, ob der persönliche Code verwendet wurde.

Übe das in der Academy: [Ein Angebot für mehrere Kampagnen vorbereiten](https://academy.mailbeez.com/de/courses/prepare-shop-email/coupon-template).
