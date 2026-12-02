<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;
use OSVLanding\Helper\ArtikelAdresse;

class VorschauWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.v031.Vorschau";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::VorschauWidget")
            ->withLabel("OSV Landing: Vorschau")
            ->withPreviewImageUrl("/images/widgets/image-box.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::IMAGE)
            ->withPosition(1037)
            ->withSearchKeyWords(["osv", "landing", "vorschau", "neuheit", "bald"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("kennzeile")->withDefaultValue("")->withName("Kennzeile (klein, gold, z. B. Vorschau · bald erhältlich)");
        $settings->createText("titel")->withDefaultValue("")->withName("Überschrift");
        $settings->createText("untertitel")->withDefaultValue("")->withName("Unterzeile (gold)");
        $settings->createTextarea("text")->withDefaultValue("")->withName("Text");
        $settings->createText("buttonText")->withDefaultValue("")->withName("Button: Text (leer = kein Button)");
        $settings->createText("buttonArtikel")->withDefaultValue("")->withName("Button: Artikel (Variantennummer). Der Button erscheint erst, wenn der Artikel im Shop aktiv ist.");
        $settings->createText("bild")->withDefaultValue("")->withName("Bild: Adresse (https://…)");
        $settings->createText("bildAlt")->withDefaultValue("")->withName("Bild: Alternativtext");

        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }

    /**
     * Button nur, wenn die Variantennummer im Shop gefunden wird. So kann die Nummer eines noch nicht bestellbaren
     * Artikels schon eingetragen sein, der Button erscheint von selbst, sobald der Artikel aktiv ist.
     */
    protected function getTemplateData($widgetSettings, $isPreview)
    {
        $nummer = trim((string)($widgetSettings['buttonArtikel']['mobile'] ?? ''));
        /** @var ArtikelAdresse $adresse */
        $adresse = pluginApp(ArtikelAdresse::class);
        $url = $adresse->url($nummer);
        return ['buttonUrl' => $url, 'artikelFehlt' => $nummer !== '' && $url === ''];
    }
}
