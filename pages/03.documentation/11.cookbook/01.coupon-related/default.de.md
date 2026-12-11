---
# http://learn.getgrav.org/content/headers
title: "Gutschein-Beispiele"
#menu: Beez-O-Graph
slug: gutschein-rezepte

routes:
    aliases:
        - /dokumentation/kochbuch/newsletter-rezepte


original_v4: true
published: true
template: tutorial
# theme: false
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

<span id="problem"></span>Mit dem Willkommensgutschein bedankst du dich für eine bestätigte Anmeldung. Einen Geschenkgutschein hat der Kunde dagegen schon bezahlt. Dafür verschickst du einen Code über den gekauften Betrag. Für beide Beispiele braucht dein Shop ein unterstütztes Gutscheinsystem.

<span id="gutschein-fr-registrierung-zum-newsletter"></span>

## Gutschein nach der Anmeldung verschicken

1. <span id="lsung"></span>Öffne unter [Inhalte → Gutscheine](/content/coupons) die **Vorlagen**. Lege zum Beispiel einen festen Rabatt von 5 € an und bestimme Gültigkeit und Einlösebedingungen.
2. Öffne [Kontakte → Anmeldung](/contacts/signup-confirmation). Wähle die Bestätigungs-E-Mail für Interessenten oder Kunden und weise die Vorlage zu, sofern die Option verfügbar ist. Melde dich mit einer erreichbaren Testadresse an und folge dem Bestätigungslink.
3. Öffne die E-Mail, die nach der Bestätigung ankommt. Prüfe den Code, das Ablaufdatum und den Abzug im Warenkorb deines Testshops. Können sich auch Personen mit bestehendem Shopkonto anmelden, teste diesen Weg ebenfalls.


## Gekauften Geschenkgutschein versenden

<span id="problem-1"></span><span id="lsung-1"></span><span id="anlegen-eines-produktes-geschenk-gutschein"></span><span id="erstellen-einer-dynamischen-empfngerliste-1"></span><span id="erstellen-der-geschenk-gutschein-email"></span>

1. Lege in deinem Shop einen Geschenkgutschein über 25 € als Artikel an.
2. Erstelle eine Liste der Käufer dieses Artikels.
3. Ordne der Gutscheinmail eine Vorlage über 25 € zu.
4. Prüfe, welche Bestellstatus deine Einrichtung als bezahlt behandelt.
5. Lege im Testshop eine bezahlte Gutscheinbestellung und eine gewöhnliche Bestellung an. Nur der Gutscheinkäufer sollte einen einlösbaren Code über 25 € erhalten.

## Gut zu wissen

- Teste eine Bestellung mit zwei Gutscheinen, bevor du mehrere pro Bestellung zulässt.
- Für einen anderen Wert verwendest du einen eigenen Artikel mit passender Vorlage.
