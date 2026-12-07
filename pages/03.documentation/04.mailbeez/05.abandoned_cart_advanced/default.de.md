---
# http://learn.getgrav.org/content/headers
title: "Warenkorberinnerung"
module_subtitle: "An offene Warenkörbe erinnern"
slug: abandoned_cart_advanced
date: 20-02-2018
published: true
publish_date: 20-02-2018
template: docs
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro,coupon, "An offene Warenkörbe erinnern"]
module:
    plans_position: after_guide
    mc_ready: true
    code: abandoned_cart_advanced
    category: [mailbeez]
    compatiblity: [comp_cre,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
    thumbnail: ''
    pro: 'pro'
    cert: 'true'
    price: '179 EUR'
    title_de: 'Verlassene Warenkoerbe - Profi'
    teaser_de: ''
    author: 'MailBeez.com'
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

Verlässt ein Kunde deinen Shop, ohne die Artikel in seinem Warenkorb zu bestellen, kann MailBeez ihm die ausgewählten Produkte noch einmal per E-Mail zeigen. Dafür muss der Warenkorb in einem Kundenkonto mit E-Mail-Adresse gespeichert sein.

Für jede Erinnerungsstufe gibt es eine gemeinsame Vorlage. Du legst Text und Wartezeit fest und kannst einen [Gutschein](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) ergänzen. MailBeez fügt beim Versand die Artikel aus dem Warenkorb des jeweiligen Kunden ein.

Für diesen Test aktivierst du im Flow **Zum ersten Kauf einladen** die Option **Leeren Warenkorb voraussetzen**. Im Flow **An offene Warenkörbe erinnern** lässt du **Auf vorherige Bestellungen prüfen?** ausgeschaltet, damit Kunden ohne frühere Bestellung infrage kommen.

[doc-example]
Lea und Sam haben sich am selben Tag in deinem Kaffeeshop registriert. Beide haben noch nie bestellt und dem Erhalt dieser E-Mails zugestimmt. Leas Warenkorb ist leer. Sam hat sich angemeldet, eine Handmühle in den Warenkorb gelegt und den Shop verlassen. Die Konten und Sams gespeicherter Warenkorb liegen im passenden Zeitfenster für die erste E-Mail. Beide Kunden warten noch auf ihre erste Nachricht. Welche Adresse erwartest du bei der ersten Einladung, welche bei der Warenkorberinnerung?
[/doc-example]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → An offene Warenkörbe erinnern** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Passende Warenkörbe auswählen**

Unter **Erste E-Mail: Wartezeit** legst du für alle passenden Warenkörbe dieselbe Frist fest, zum Beispiel zwei Tage. Unter **Höchstalter für den Einstieg** gibst du an, wie weit MailBeez bei der Auswahl der Warenkörbe für die erste Erinnerung zurückblickt. Möchtest du nur bisherige Käufer anschreiben, aktiviere **Auf vorherige Bestellungen prüfen?**.
[/doc-step]
[doc-step]
**Abstand zwischen den Nachrichten festlegen**

Wähle unter **Anzahl der E-Mails** eine E-Mail oder ergänze eine weitere. Unter **Wartezeit vor E-Mail 2** kannst du etwa drei Tage eintragen. In der ersten E-Mail genügt eine kurze Erinnerung an den offenen Warenkorb.

Möchtest du erst in der zweiten einen Rabatt anbieten, wähle dort **Gutschein Vorlage - Zweite Erinnerung**. Bei einer wiederkehrenden Erinnerung lassen sich die Wartezeit vor dem ersten Durchlauf und der Abstand zwischen den Wiederholungen getrennt einstellen.
[/doc-step]
[doc-step]
**Den Weg zurück in den Shop prüfen**

Nutze ein angemeldetes Testkonto mit einem ausreichend alten Warenkorb. Vergleiche die Produkte in der Testmail mit dem gespeicherten Warenkorb und folge dann dem Link zurück in den Shop. Nutzt du auch [Zum ersten Kauf einladen](/mailbeez/nopurchase_advanced), kannst du diesen zweiten Flow auf Konten mit leerem Warenkorb beschränken.
[/doc-step]
[/doc-steps]

## Die Auswahl prüfen

Starte im Testshop beide Flows im [Simulationsmodus](/configbeez/config_simulation). Vergleiche die Empfänger der jeweils ersten E-Mail mit deiner Vorhersage. Bei **Zum ersten Kauf einladen** sollte nur Leas Adresse stehen. Bei **An offene Warenkörbe erinnern** sollte nur Sams Adresse stehen. Öffne Sams simulierte Erinnerung und prüfe, ob sie die Handmühle zeigt.

Soll der Text zum Produkt passen? Im Rezept [Warenkorberinnerungen nach Produkt gestalten](/tutorials-und-rezepte/warenkorberinnerungen-nach-produkt) siehst du, wie das mit eigenen Flows gelingt.

Wie du Empfängerauswahl und Zeitplan prüfst, liest du unter [Den ersten Lauf prüfen](/quickstart/step-3-set-forget#den-ersten-lauf-pruefen).

## Gutschein einrichten

Öffne die Vorschau beider E-Mails. Hast du den Gutschein nur für die zweite Erinnerung ausgewählt, sollte die erste allein die Artikel und den Link zum Warenkorb zeigen. In der zweiten sollte der Kunde auch seinen Code finden.
