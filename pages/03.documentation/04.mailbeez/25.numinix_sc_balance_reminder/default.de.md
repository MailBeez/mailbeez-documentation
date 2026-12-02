---
title: "Numinix-Guthabenerinnerung"
module_subtitle: "Zen-Cart-Kunden an ihr verbleibendes Guthaben erinnern"
slug: numinix_sc_balance_reminder
template: docs
visible: true
published: true
module:
    code: numinix_sc_balance_reminder
    category:
        - mailbeez
    compatiblity:
        - comp_zencart
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/icon_32.png'
    pro: pro
    cert: 'true'
    price: '99 EUR'
    title_en: 'Numinix Store Credit: Balance Reminder'
    teaser_en: 'This module will periodically send a store credit balance reminder to your customers.'
    title_de: 'Numinix Store Credit: Balance Reminder'
    teaser_de: 'This module will periodically send a store credit balance reminder to your customers.'
    author: MailBeez.com
taxonomy:
    migration_status: done
    category:
        - docs
    tag:
        - pro
        - "Numinix Store Credit – Guthabenerinnerung"
---

[doc-callout type="note" title="Früheres Kampagnenmodul"]
Für einen aktuellen Shop wählst du den Flow unter [Automatisierung](/mailbeez). [Zur Referenz für ältere Versionen](/legacy).
[/doc-callout]

Hat ein Kunde bei dir noch Guthaben, hilft ihm eine Erinnerung vor dem nächsten Einkauf. Dafür benötigt der Shop die Erweiterung [Numinix Store Credit & Reward Points](https://www.numinix.com/plugins/zen-cart-plugins/taxes-order-totals/store-credit-and-reward-dollars).

Die Erinnerung hilft, wenn ein Kunde sein Guthaben vergessen hat. Nenne den Betrag deutlich, damit er ihn beim nächsten Einkauf einplanen kann.

1. Lege das Mindestguthaben für eine Erinnerung fest.
2. Wähle die Anzahl der Nachrichten pro Lauf und den Abstand zwischen Mitteilungen. Nutzt du [Numinix Store Credit – Guthaben für Bewertungen](/mailbeez/numinix_sc_review_reward), berücksichtigt das Modul auch diese Nachricht bei der Berechnung des nächsten Termins.
3. Prüfe den angezeigten Betrag mit einem passenden Kundenkonto. Der mitgelieferte Filter [Numinix-Guthaben in E-Mails anzeigen](/filterbeez/filter_add_numinix_sc_balance) stellt das aktuelle Guthaben auch in anderen Vorlagen bereit.

[plugin:content-inject](/content_blocks/pro_responsive_template)
