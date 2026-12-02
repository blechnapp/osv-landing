<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;
use OSVLanding\Helper\ArtikelAdresse;

class EinstiegWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.v030.Einstieg";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::EinstiegWidget")
            ->withLabel("OSV Landing: Einstieg")
            ->withPreviewImageUrl("/images/widgets/image-box.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::IMAGE)
            ->withPosition(1010)
            ->withSearchKeyWords(["osv", "landing", "einstieg", "hero"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("kennzeile")->withDefaultValue("")->withName("Kennzeile (klein über der Überschrift)");
        $settings->createText("titel")->withDefaultValue("")->withName("Überschrift");
        $settings->createText("untertitel")->withDefaultValue("")->withName("Unterzeile (gold)");
        $settings->createTextarea("text")->withDefaultValue("")->withName("Text");
        $settings->createText("buttonText")->withDefaultValue("")->withName("Button: Text (leer = kein Button)");
        $settings->createText("buttonArtikel")->withDefaultValue("")->withName("Button: Artikel (Variantennummer, z. B. 1S504F27). Ist der Artikel nicht mehr im Shop, verschwindet der Button.");
        $settings->createText("buttonZiel")->withDefaultValue("")->withName("Button: Ziel-Adresse (nur wenn kein Artikel eingetragen)");
        $settings->createText("bild")->withDefaultValue("")->withName("Bild: Adresse (https://…)");
        $settings->createText("bildAlt")->withDefaultValue("")->withName("Bild: Alternativtext");
        $settings->createText("bildHinweis")->withDefaultValue("")->withName("Bild: Hinweis unten rechts auf dem Bild (z. B. Mit Herzblut gefertigt & fotografiert | Kulisse digital inszeniert)");
        $settings->createText("bildAusschnitt")->withDefaultValue("")->withName("Bild: Ausschnitt (z. B. 50% 62%, leer = 60% 50%)");
        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }

    /**
     * Button-Ziel: Bei eingetragener Variantennummer kommt die Adresse aus der Shop-Suche. Liefert die Suche nichts
     * (Variante inaktiv oder nicht sichtbar), gibt es keinen Button, damit nie auf eine Fehlerseite verlinkt wird.
     * Muster wie OSVBadges (Aktionskachel), live seit 27.11.2026.
     */
    protected function getTemplateData($widgetSettings, $isPreview)
    {
        $nummer = trim((string)($widgetSettings['buttonArtikel']['mobile'] ?? ''));
        $ziel = trim((string)($widgetSettings['buttonZiel']['mobile'] ?? ''));
        if ($nummer === '') {
            return ['buttonUrl' => $ziel, 'artikelFehlt' => false];
        }
        /** @var ArtikelAdresse $adresse */
        $adresse = pluginApp(ArtikelAdresse::class);
        $url = $adresse->url($nummer);
        return ['buttonUrl' => $url, 'artikelFehlt' => $url === ''];
    }
}
