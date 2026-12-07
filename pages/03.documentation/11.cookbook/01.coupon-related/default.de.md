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

<span id="problem-1"></span><span id="lsung-1"></span><span id="anlegen-eines-produktes-geschenk-gutschein"></span><span id="erstellen-einer-dynamischen-empfngerliste-1"></span>Lege in deinem Shop einen Geschenkgutschein über 25 € als eigenen Artikel an.

Wähle für die Empfängerliste die Kunden aus, die den Gutscheinartikel gekauft haben, und ordne der Gutscheinmail die Vorlage über 25 € zu. Prüfe, welche Bestellstatus deine Einrichtung berücksichtigt, bevor du eine Bestellung als bezahlt behandelst.

<span id="erstellen-der-geschenk-gutschein-email"></span>Teste eine bezahlte Gutscheinbestellung und eine Bestellung mit gewöhnlichen Artikeln. Nur der Käufer des Gutscheins soll einen einlösbaren Code über 25 € erhalten.

Prüfe eine Bestellmenge von zwei Stück, bevor du mehrere Gutscheine in einer Bestellung anbietest. Für einen anderen Nennwert verwendest du einen eigenen Artikel mit passender Vorlage.
