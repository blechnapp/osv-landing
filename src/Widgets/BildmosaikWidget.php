<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;

class BildmosaikWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.v031.Bildmosaik";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::BildmosaikWidget")
            ->withLabel("OSV Landing: Bildmosaik")
            ->withPreviewImageUrl("/images/widgets/image-carousel.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::IMAGE)
            ->withPosition(1035)
            ->withSearchKeyWords(["osv", "landing", "mosaik", "bilder", "fotos"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("titel")->withDefaultValue("")->withName("Überschrift");
        $settings->createText("untertitel")->withDefaultValue("")->withName("Unterzeile (optional)");

        $bilder = $settings->createVerticalContainer("bilder")
            ->withList(1)
            ->withName("Bild (das erste wird groß)");
        $bilder->children->createText("bild")->withDefaultValue("")->withName("Bild: Adresse (https://…)");
        $bilder->children->createText("alt")->withDefaultValue("")->withName("Alternativtext");
        $bilder->children->createText("hinweis")->withDefaultValue("")->withName("Hinweis auf dem Bild (optional, z. B. Kulisse digital inszeniert)");

        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }
}
