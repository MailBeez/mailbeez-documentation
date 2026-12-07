---
# http://learn.getgrav.org/content/headers
title: "Willkommensemail"
module_subtitle: "Neue Kunden begrüßen"
slug: create_account
# menu: Willkommens Email
date: 10-05-2011
published: true
publish_date: 10-05-2011
# unpublish_date: 10-05-2011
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
    tag: [pro, "Neue Kunden begrüßen"]
module:
    plans_position: after_guide
    code: 'create_account'
    category: [mailbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/05/icon_32.png'
    pro: 'pro'
    cert: 'true'
    price: '29 EUR'
    title_en: 'Welcome Email'
    teaser_en: 'Send a welcome email to new customers'
    title_de: 'Willkommens Email'
    teaser_de: 'Sende eine Begr&uuml;ssung an neue Kunden'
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

Mit MailBeez kannst du jeden neuen Kunden nach der Registrierung persönlich in deinem Shop begrüßen. Stelle deinen Shop und dein Team kurz vor und zeige, an wen sich der Kunde mit einer Frage wenden kann. Falls dein Shopsystem eine automatische Kontobestätigung verschickt, erhält der Kunde die Willkommensmail zusätzlich. Den Zeitpunkt für deinen Gruß legst du in MailBeez fest.

Die Registrierung löst den Flow aus. Auch wer direkt danach bestellt, kann den Gruß bekommen. Möchtest du gezielt Kunden vor ihrer ersten Bestellung anschreiben, nutze [Erstkauf fördern](/mailbeez/nopurchase_advanced).

[doc-example]

Hallo Lea,

schön, dass du zu uns gefunden hast! Ich bin Anna. Bei uns im Laden stehen mein Team und ich jeden Tag in der Fahrradwerkstatt. Suchst du ein Ersatzteil und bist dir unsicher, ob es an dein Rad passt? Antworte einfach auf diese E-Mail. Ein Foto vom alten Teil hilft uns oft schon weiter.

Viele Grüße aus der Werkstatt

Anna

[/doc-example]

Mit einem eigenen Flow kannst du [neue Abonnenten passend zu ihrem Interesse begrüßen](/mailbeez/eigene-flows#begruessung-nach-thema).

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Neue Kunden begrüßen** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Den Zeitpunkt für den Gruß wählen**

Trägst du unter **Wartezeit nach der Registrierung** eine 0 ein, kann MailBeez die Begrüßung beim nächsten geplanten Lauf verschicken. Möchtest du einen Tag warten, trage 1 ein. Das **Höchstalter des Kundenkontos** muss größer als die Wartezeit sein. Mit 7 Tagen kommen beim Start nur Konten infrage, die vor weniger als einer Woche angelegt wurden.
[/doc-step]
[doc-step]
**Die persönliche Begrüßung schreiben**

Öffne die Willkommensmail im E-Mail-Editor. Füge bei der Anrede den Platzhalter für den Vornamen ein und unterschreibe mit dem Namen der Person, die deine Kunden begrüßt. Lädt die Nachricht zum Antworten ein, verwende eine Antwortadresse, die dein Team liest.
[/doc-step]
[/doc-steps]

Öffne die Vorschau mit einem Testkonto. Steht der richtige Vorname in der Anrede? Schicke dir eine Testmail und antworte darauf, um zu sehen, ob die Antwort bei deinem Team ankommt. Unter [Den ersten Lauf prüfen](/quickstart/step-3-set-forget#den-ersten-lauf-pruefen) kannst du vor dem Versand auch die Empfängerauswahl kontrollieren.

## Einen Willkommensgutschein anbieten

Möchtest du neuen Kunden einen Rabatt anbieten, wähle unter **Willkommensgutschein** eine Gutscheinvorlage. Jeder Empfänger erhält einen persönlichen Code. Unter **Gültigkeit in Tagen** sind 14 Tage ab Versand voreingestellt. Für eine Begrüßung ohne Rabatt lasse **Kein Gutschein** ausgewählt.

Öffne die Willkommensmail im E-Mail-Editor. Fehlt der Gutschein im Entwurf, füge dort einen Gutscheinblock ein, wo du den Rabatt anbietest. In der Vorschau siehst du den Beispielcode und das Ablaufdatum.
