<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;
use OSVLanding\Helper\ArtikelAdresse;

class ArtikelkartenWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.v030.Artikelkarten";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::ArtikelkartenWidget")
            ->withLabel("OSV Landing: Artikelkarten")
            ->withPreviewImageUrl("/images/widgets/image-box.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::IMAGE)
            ->withPosition(1038)
            ->withSearchKeyWords(["osv", "landing", "artikel", "karten", "weitere"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("titel")->withDefaultValue("")->withName("Überschrift");
        $settings->createText("untertitel")->withDefaultValue("")->withName("Unterzeile (optional)");

        $karten = $settings->createVerticalContainer("karten")
            ->withList(1)
            ->withName("Karte");
        $karten->children->createText("bild")->withDefaultValue("")->withName("Bild: Adresse (https://…)");
        $karten->children->createText("alt")->withDefaultValue("")->withName("Alternativtext");
        $karten->children->createText("titel")->withDefaultValue("")->withName("Titel");
        $karten->children->createText("artikel")->withDefaultValue("")->withName("Artikel (Variantennummer, optional). Ist er im Shop aktiv, wird die Karte zum Link.");
        $karten->children->createText("hinweis")->withDefaultValue("")->withName("Hinweis ohne Link (z. B. 2013, nicht mehr erhältlich)");

        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }

    /**
     * Je Karte die Shop-Adresse aus der Variantennummer. Nicht gefunden = Karte ohne Link, nie eine Fehlerseite.
     */
    protected function getTemplateData($widgetSettings, $isPreview)
    {
        $karten = $widgetSettings['karten']['mobile'] ?? [];
        /** @var ArtikelAdresse $adresse */
        $adresse = pluginApp(ArtikelAdresse::class);
        $urls = [];
        $fehlen = [];
        if (is_array($karten)) {
            foreach ($karten as $i => $karte) {
                $nummer = trim((string)($karte['artikel'] ?? ''));
                $url = $adresse->url($nummer);
                $urls[$i] = $url;
                if ($nummer !== '' && $url === '') {
                    $fehlen[] = $nummer;
                }
            }
        }
        return ['kartenUrls' => $urls, 'artikelFehlen' => $fehlen];
    }
}
