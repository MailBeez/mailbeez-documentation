---
title: "Wie E-Mails ankommen"
slug: e-mail-zustellung
template: docs
visible: false
taxonomy:
    category: [docs]
    tag: [SPF, DKIM, DMARC, Gmail, Yahoo, Gambio, SMTP, ESP, MailBeez.Email, List-Unsubscribe, Ein-Klick-Abmeldung, Zustellereignisse, Absenderdomain, Rückläufer, E-Mail-Versand]
---

Die Versandmethode bestimmt, wie MailBeez E-Mails an den Mailserver übergibt und wo du den Versand nachverfolgen kannst.

<span id="methodenvergleich"></span>

## Versandmethode wählen

Ein E-Mail-Versanddienst (Email Service Provider, kurz ESP) verschickt Nachrichten in deinem Auftrag. SMTP ist das Protokoll, mit dem eine E-Mail an einen Mailserver übergeben wird. Auch dein Shop kann im Hintergrund SMTP verwenden. Mit **Shop** oder **SMTP** wählst du in MailBeez, welche Verbindung für den Versand genutzt wird.

| Methode | Verbindung | Wo prüfen? |
| --- | --- | --- |
| **Shop** | Versand im Shop | Mail-Log im Shop oder beim Hoster |
| **SMTP** | SMTP-Zugang beim Anbieter | Protokoll oder Rückläufer beim Anbieter |
| **MailBeez.Email** | Konto bei MailBeez | **Meldungen** und **Rückläufer** in MailBeez V5 |

Mit **Shop** nutzt MailBeez denselben Versandweg wie deine Bestellbestätigungen. Kläre vor dem Versand von Newslettern oder anderen Rundmails mit deinem Serverhoster, ob der Mailserver für den Massenversand geeignet ist und welche Versandlimits gelten.

Wähle **SMTP**, wenn sich MailBeez direkt mit deinem Versanddienst verbinden soll. Möchte dein Support eine Erinnerung direkt in MailBeez nachverfolgen, eignet sich **MailBeez.Email**.

Im selbst betriebenen Shop richtest du die Verbindung unter [Versandmethode](/configbeez/config_email_engine) ein. Bei einem gehosteten MailBeez-Konto verwaltet MailBeez Services diese Einstellungen.

### Wie Gambio E-Mails beim Versand über Shop archiviert

Mit der Versandmethode **Shop** speichert Gambio jede MailBeez-Nachricht
in der Datenbanktabelle `emails`. Ein Newsletter an 5.000 Empfänger
füllt das Gambio-Archiv also mit 5.000 zusätzlichen Nachrichten.

Wenn du künftige MailBeez-Nachrichten außerhalb des Gambio-Archivs
versenden möchtest, wähle in MailBeez **SMTP**. Verschickt Gambio deine
Bestellbestätigungen über SMTP, übernimm Server, Port, Verschlüsselung
und Zugangsdaten aus diesen Einstellungen. Dabei gelten für MailBeez
dieselben Versandlimits wie für deinen Shop. Du kannst auch
**MailBeez.Email** wählen. Beide Versandwege umgehen das Gambio-Archiv.

### Was MailBeez.Email übernimmt

Erreicht dein Kaffee-Newsletter das Versandlimit deines Hosters, kannst du
ihn über MailBeez.Email verschicken. Der Dienst nutzt Mailserver in der EU,
die geprüften MailBeez-Kunden vorbehalten sind. MailBeez überwacht die
Zustellung und verarbeitet Rückläufer automatisch. Nimmt eine Adresse
keine E-Mails mehr an, kann dein Support den gemeldeten Grund unter
**Rückläufer** nachlesen.

MailBeez hilft dir, SPF, DKIM und DMARC für deine Absenderdomain
einzurichten. Die DNS-Einträge veröffentlicht die Person, die deine Domain
verwaltet. Ein Angebot für deinen Shop kannst du auf der
[Produktseite von MailBeez.Email](https://www.mailbeez.de/mailbeez-email) anfordern.

## Die Absenderdomain prüfen

Im Postfach steht als Absender zum Beispiel `hallo@kaffee.example`. Über Einträge im DNS kann der empfangende Mailserver prüfen, woher die Nachricht stammt. Dabei haben SPF, DKIM und DMARC unterschiedliche Aufgaben.

- **SPF · Darf dieser Server senden?**<br>
  Die Domain der technischen Rücksendeadresse legt im DNS fest, welche Server für sie senden dürfen. Der empfangende Server gleicht die IP-Adresse des Versandservers mit diesen Angaben ab. Im Feld „Von“ kann eine andere Domain stehen.
- **DKIM · Ist die Signatur gültig?**<br>
  Der Versanddienst signiert Teile der Nachricht. Der empfangende Mailserver prüft die Signatur mit dem öffentlichen Schlüssel aus dem DNS der signierenden Domain. Ändert sich signierter Inhalt unterwegs, kann die Prüfung fehlschlagen.
- **DMARC · Passt die geprüfte Domain zum sichtbaren Absender?**<br>
  DMARC ist erfolgreich, wenn SPF oder DKIM erfolgreich ist **und** die dabei geprüfte Domain zur sichtbaren Absenderdomain passt. Beim gelockerten Abgleich kann etwa `bounce.kaffee.example` zu `kaffee.example` passen. Beim strengen Abgleich müssen die Domains identisch sein.

Angenommen, dein Versanddienst verwendet eine eigene Rücksendedomain. SPF kann für die Domain des Dienstes erfolgreich sein, DKIM für `kaffee.example`. Der empfangende Mailserver kann dann `dmarc=pass` melden, weil die DKIM-Signatur zur sichtbaren Absenderdomain passt. Sind beide Prüfungen nur für die fremde Domain des Dienstes erfolgreich, frage deinen Anbieter, wie du DKIM für deine Shopdomain einrichtest.

Für Nachrichten, die DMARC nicht bestehen, gibt der Domaininhaber eine Richtlinie vor. **none** dient der Beobachtung, **quarantine** bittet um eine Behandlung als verdächtige Nachricht und **reject** um Ablehnung. Eine Berichtsadresse im DMARC-Eintrag (`rua`) gibt an, wohin die Sammelberichte gehen.

Bevor du die Richtlinie verschärfst, prüfe anhand der Berichte alle Dienste, die unter deiner Domain senden. Dazu gehören etwa dein Shop und das Supportpostfach. Wo eine angenommene Nachricht landet, entscheidet der empfangende Dienst.

### Wann verlangen Gmail und Yahoo DMARC?

Beide Anbieter verlangen von allen Absendern mindestens SPF oder DKIM.
Wer **große Mengen versendet**, braucht **SPF und DKIM** sowie eine
veröffentlichte DMARC-Richtlinie. Für den Einstieg genügt `p=none`.
Die Nachrichten müssen DMARC trotzdem bestehen. Dazu muss eine der
erfolgreich geprüften Domains zur sichtbaren Absenderdomain passen.
[Gmail-Richtlinien für Absender](https://support.google.com/mail/answer/81126?hl=de) · [Yahoo-Richtlinien für Absender](https://senders.yahooinc.com/best-practices/)

**![](gmail.png?width=20&height=20&classes=installation-platform-icon) Gmail**<br>
Google zählt alle Nachrichten derselben Hauptdomain, auch die von Subdomains.
Versendet dein Shop innerhalb von 24 Stunden 2.500 Bestellnachrichten und
2.500 Newsletter an **private Gmail-Konten**, zählen beide zusammen. Die
Schwelle liegt bei rund 5.000 Nachrichten in 24 Stunden. Nach der ersten
Einstufung gelten die Regeln auch an Tagen mit weniger Versand.
[So zählt Google](https://support.google.com/mail/answer/14229414?hl=de)

**![](yahoo.png?width=20&height=20&classes=installation-platform-icon) Yahoo**<br>
Bei Yahoo gelten die Regeln für Absender mit hohem Versandvolumen. Einen
festen Schwellenwert nennt Yahoo nicht. Verschickst du regelmäßig Newsletter
an Yahoo-Adressen, richte DMARC vor der nächsten großen Aussendung ein.
[So stuft Yahoo Absender ein](https://senders.yahooinc.com/faqs/)

<span id="testnachricht"></span>

### Eine Nachricht aus deinem Shop prüfen

1. Öffne für **MailBeez.Email** unter **Versandmethode** die **Domain-Prüfung**. Gib die dort angezeigten Hostnamen und Werte an die Person weiter, die dein DNS verwaltet. MailBeez sucht den DMARC-Eintrag direkt bei der verbundenen Domain. Auch eine von der übergeordneten Domain geerbte Richtlinie kann gelten. Bei **Shop** oder **SMTP** bekommst du die DNS-Vorgaben vom tatsächlichen Versanddienst.
2. Schicke eine Test-E-Mail an ein eigenes Postfach. Öffne den Nachrichtenquelltext oder die vollständigen Kopfzeilen. Suche unter `Authentication-Results` nach den Ergebnissen des empfangenden Dienstes für `spf=`, `dkim=` und `dmarc=`. Ist DMARC fehlgeschlagen, vergleiche die Domains bei `smtp.mailfrom` und `header.d` mit `header.from`.
3. Prüfe, in welchem Ordner die E-Mail angekommen ist, und antworte darauf. So siehst du, wie die Zustellung **bei diesem Postfach** funktioniert und wo Kundenantworten ankommen.

Die technischen Standards findest du unter [SPF (RFC 7208)](https://www.rfc-editor.org/info/rfc7208/), [DKIM (RFC 6376)](https://www.rfc-editor.org/info/rfc6376/) und [DMARC (RFC 9989)](https://www.rfc-editor.org/info/rfc9989/).

## Abmeldung direkt im Postfach ermöglichen

Gmail, Yahoo Mail und andere E-Mail-Programme können neben dem Absender
eine eigene Schaltfläche zum Abbestellen anzeigen. Damit MailBeez die
dafür nötigen Kopfzeilen einfügt, wähle **SMTP** oder **MailBeez.Email**.
Bei **Shop** übergibt MailBeez die Nachricht ohne diese Kopfzeilen an die
Versandfunktion des Shops.

Gmail und Yahoo verlangen von Massenversendern die Ein-Klick-Abmeldung
für Werbe-E-Mails wie deinen Kaffee-Newsletter. Eine reine
Bestellbestätigung ist davon ausgenommen. Lasse den Abmeldelink auch im
Newsletter selbst gut sichtbar. Wer die Abmeldung leicht findet, hat
weniger Anlass, die Nachricht als Spam zu melden.
[Gmail-Vorgaben zur Abmeldung](https://support.google.com/mail/answer/14229414?hl=de) · [Yahoo-Vorgaben zur Abmeldung](https://senders.yahooinc.com/faqs/)

Öffne zur Kontrolle den Nachrichtenquelltext eines Newsletters in deinem
eigenen Postfach. Unter `List-Unsubscribe` sollte eine HTTPS-Adresse
stehen, unter `List-Unsubscribe-Post` der Wert `List-Unsubscribe=One-Click`.
Eine gültige DKIM-Signatur muss beide Kopfzeilen abdecken. Ob die
Schaltfläche erscheint, entscheidet der Postfachanbieter auch bei
vorhandenen Kopfzeilen selbst.
[Ein-Klick-Abmeldung (RFC 8058)](https://www.rfc-editor.org/rfc/rfc8058#section-3.1)

<span id="zustellmeldungen"></span>

## Zustellmeldungen lesen

MailBeez übergibt die Erinnerung an den Versanddienst. Der Dienst versucht, sie zuzustellen, und kann die Antwort des empfangenden Servers an MailBeez melden. Das sind **ESP-Ereignisse**. Beispiele findest du in der App unter **System → Versand & Status → E-Mail-Zustellung → Zustellung verstehen**. Wähle **Versandverlauf** oder **Zustellbarkeit verbessern**.

| Beispiel in der App | Was die Meldung für diese E-Mail bedeutet |
| --- | --- |
| **Angenommen** | Der empfangende Server hat die E-Mail angenommen. Ob sie im Posteingang oder im Spamordner liegt, geht aus dieser Meldung nicht hervor. Bitte den Empfänger, nach dem Absender zu suchen und Spamordner und Postfachregeln zu prüfen. |
| **Verzögert** | Der empfangende Server bittet um einen späteren Versuch. Warte auf die nächste Meldung. MailBeez.Email versucht die Zustellung erneut. |
| **Abgelehnt** | Der empfangende Server hat die E-Mail abgewiesen. Lies die Begründung. Eine Ablehnung wegen der Absenderdomain erfordert eine andere Korrektur als eine ungültige Adresse. |
| **Hard Bounce** | Die Zustellung ist dauerhaft gescheitert, etwa weil es die Adresse nicht gibt. Kläre die Adresse mit dem Kunden, bevor du sie erneut verwendest. |
| **Soft Bounce** | Die Zustellung ist vorübergehend gescheitert, etwa weil das Postfach voll ist. Prüfe, ob inzwischen eine weitere Meldung vorliegt, bevor du noch einmal sendest. |
| **Keine Antwort** | Der Versanddienst hat vergeblich auf eine rechtzeitige Antwort gewartet. Ob die E-Mail angenommen wurde, bleibt offen. Prüfe spätere Meldungen oder bitte den Versanddienst, die Nachricht nachzuverfolgen. |

Vor einem Zustellversuch kann **In Warteschlange** erscheinen, später auch eine **Beschwerde** oder **Abmeldung**. Stelle bei einer Beschwerde oder Abmeldung den Werbeversand an diese Adresse ein. Öffnungs- und Klicksignale werden getrennt von der Zustellung erfasst.

Um eine versendete Nachricht zu finden, suche unter [Versand & Status](/sending-status) nach Adresse und Versanddatum. Prüfe zuerst die Versandzeit und ob bei der Übergabe ein Fehler auftrat. War die Übergabe erfolgreich, zeigt dir die letzte Meldung des Versanddienstes, wie weit die Nachricht gekommen ist.

Übe das in der Akademie: [Den Versandweg auswählen](https://academy.mailbeez.com/de/courses/prepare-shop-email/sending-route).
