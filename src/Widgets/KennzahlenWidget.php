<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;

class KennzahlenWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.v030.Kennzahlen";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::KennzahlenWidget")
            ->withLabel("OSV Landing: Kennzahlen")
            ->withPreviewImageUrl("/images/widgets/text.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::TEXT)
            ->withPosition(1022)
            ->withSearchKeyWords(["osv", "landing", "kennzahlen", "zahlen", "fakten"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("kennzeile")->withDefaultValue("")->withName("Kennzeile über den Kacheln (klein, optional)");

        $kacheln = $settings->createVerticalContainer("kacheln")
            ->withList(1)
            ->withName("Kachel");
        $kacheln->children->createText("wert")->withDefaultValue("")->withName("Wert (groß, z. B. 1957 bis 1991)");
        $kacheln->children->createText("text")->withDefaultValue("")->withName("Text darunter");

        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }
}
