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

Begrüße jeden neuen Kunden nach der Registrierung persönlich. Stelle dein Team kurz vor und zeige, an wen man sich mit Fragen wendet.

Die Registrierung startet den Flow. Auch wer sofort bestellt, bekommt den Gruß. Für Kunden, die noch nicht bestellt haben, nutze [Erstkauf fördern](/mailbeez/nopurchase_advanced).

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

- **Wartezeit nach der Registrierung**<br>
  0 versendet beim nächsten geplanten Lauf, 1 wartet einen Tag.
- **Höchstalter des Kundenkontos**<br>
  Muss länger als die Wartezeit sein. Mit 7 Tagen erfasst der erste Lauf nur Konten der letzten Woche.
[/doc-step]
[doc-step]
**Die persönliche Begrüßung schreiben**

Öffne die Willkommensmail im E-Mail-Editor. Füge bei der Anrede den Platzhalter für den Vornamen ein und unterschreibe mit dem Namen der Person, die deine Kunden begrüßt. Lädt die Nachricht zum Antworten ein, verwende eine Antwortadresse, die dein Team liest.
[/doc-step]
[/doc-steps]

Bevor du den Flow einschaltest:

- Öffne die Vorschau mit einem Testkonto und prüfe den Vornamen.
- Schicke dir eine Testmail und antworte darauf. Prüfe, ob die Antwort bei deinem Team ankommt.
- [Prüfe den ersten Lauf](/quickstart/step-3-set-forget#den-ersten-lauf-pruefen), um zu sehen, welche Konten infrage kommen.

Übe das in der Academy: [Eine Willkommensmail mit optionalem Gutschein schreiben](https://academy.mailbeez.com/de/courses/write-with-optional-fields).

## Gut zu wissen

Verschickt dein Shop eine automatische Kontobestätigung, kommt die Willkommensmail als eigene E-Mail.

## Einen Willkommensgutschein anbieten

1. Wähle unter **Willkommensgutschein** eine Vorlage. Jeder Empfänger erhält einen persönlichen Code. Ohne Rabatt lässt du **Kein Gutschein** ausgewählt.
2. Unter **Gültigkeit in Tagen** sind 14 Tage ab Versand voreingestellt.
3. Zeigt die E-Mail den Gutschein noch nicht, füge im E-Mail-Editor einen Gutscheinblock ein. Die Vorschau zeigt einen Beispielcode und das Ablaufdatum.
