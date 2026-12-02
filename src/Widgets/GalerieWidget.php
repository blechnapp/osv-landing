<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;

class GalerieWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.v031.Galerie";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::GalerieWidget")
            ->withLabel("OSV Landing: Galerie")
            ->withPreviewImageUrl("/images/widgets/image-carousel.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::IMAGE)
            ->withPosition(1030)
            ->withSearchKeyWords(["osv", "landing", "galerie", "rückblick"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("titel")->withDefaultValue("")->withName("Überschrift");
        $settings->createText("untertitel")->withDefaultValue("")->withName("Unterzeile");
        $settings->createCheckbox("raster")->withDefaultValue(false)->withName("Alle Bilder im Raster zeigen (sonst eine Reihe zum Wischen)");

        $eintraege = $settings->createVerticalContainer("eintraege")
            ->withList(1)
            ->withName("Eintrag");
        $eintraege->children->createText("bild")->withDefaultValue("")->withName("Bild: Adresse (https://…)");
        $eintraege->children->createText("titel")->withDefaultValue("")->withName("Titel (groß)");
        $eintraege->children->createText("untertitel")->withDefaultValue("")->withName("Unterzeile");
        $eintraege->children->createText("markierung")->withDefaultValue("")->withName("Markierung oben links (optional, z. B. Neu)");

        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }
}
