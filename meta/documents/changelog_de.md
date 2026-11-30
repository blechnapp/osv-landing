# Änderungen

## 0.2.3 (30.11.2026)
- Bausteine auf die Shop-Breite begrenzt (1300 px mittig, 15 px Rand wie .container-max). Vorher liefen sie über die ganze Bildschirmbreite, der Einstieg wurde auf breiten Bildschirmen riesig.
- Einstieg-Bild niedriger (260 bis 400 px statt 300 bis 480 px).

## 0.2.2 (30.11.2026)
- Keine <style>-Blöcke mehr: plentyShop LTS legt die Seite zusätzlich als Vorlage für Vue im Browser ab, Vue warf an den Stil-Blöcken einen JavaScript-Fehler (appendChild). Alle Angaben stehen jetzt als style-Attribut am Element, Handy/Rechner über flex-wrap und clamp() statt Medienabfragen.
- Abschluss: Leerzeile im Text = neuer Absatz.
- Vorlagen nach Widgets/v022/ verschoben (Twig-Zwischenspeicher).

## 0.2.1 (30.11.2026)
- Jeder Baustein liefert genau ein äußeres Element (div.widget), wie die Bausteine von plentyShop LTS. Vorher lagen Stil und Inhalt nebeneinander, im ShopBuilder blieben die Bausteine unsichtbar und ließen sich nicht anklicken.
- Vorlagen umbenannt (Widgets.Einstieg usw.), damit Plenty keine zwischengespeicherte alte Vorlage ausliefert.

## 0.2.0 (30.11.2026)
- Einstieg: Button kann auf einen Artikel zeigen (Variantennummer). Die Adresse kommt aus der Shop-Suche; ist der Artikel nicht mehr aktiv oder sichtbar, wird der Button ausgeblendet statt auf eine Fehlerseite zu führen.

## 0.1.0 (30.11.2026)
- Vier ShopBuilder-Bausteine für Landingpages: Einstieg (Bild, Überschrift, Text, Button), Text mit Fakten, Galerie (Bilder mit Titel und Unterzeile), Abschluss.
- Reines HTML und CSS, kein JavaScript. Alle Regeln beginnen mit .osvl-.
