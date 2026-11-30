<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;

class EinstiegWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.EinstiegWidget";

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
        $settings->createText("buttonZiel")->withDefaultValue("")->withName("Button: Ziel (Adresse oder #anker)");
        $settings->createText("bild")->withDefaultValue("")->withName("Bild: Adresse (https://…)");
        $settings->createText("bildAlt")->withDefaultValue("")->withName("Bild: Alternativtext");
        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }
}
