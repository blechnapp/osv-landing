# Änderungen

## 0.2.1 (30.11.2026)
- Jeder Baustein liefert genau ein äußeres Element (div.widget), wie die Bausteine von plentyShop LTS. Vorher lagen Stil und Inhalt nebeneinander, im ShopBuilder blieben die Bausteine unsichtbar und ließen sich nicht anklicken.
- Vorlagen umbenannt (Widgets.Einstieg usw.), damit Plenty keine zwischengespeicherte alte Vorlage ausliefert.

## 0.2.0 (30.11.2026)
- Einstieg: Button kann auf einen Artikel zeigen (Variantennummer). Die Adresse kommt aus der Shop-Suche; ist der Artikel nicht mehr aktiv oder sichtbar, wird der Button ausgeblendet statt auf eine Fehlerseite zu führen.

## 0.1.0 (30.11.2026)
- Vier ShopBuilder-Bausteine für Landingpages: Einstieg (Bild, Überschrift, Text, Button), Text mit Fakten, Galerie (Bilder mit Titel und Unterzeile), Abschluss.
- Reines HTML und CSS, kein JavaScript. Alle Regeln beginnen mit .osvl-.
