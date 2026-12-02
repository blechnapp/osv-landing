<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;

class ZeitleisteWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.v030.Zeitleiste";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::ZeitleisteWidget")
            ->withLabel("OSV Landing: Zeitleiste")
            ->withPreviewImageUrl("/images/widgets/text.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::TEXT)
            ->withPosition(1024)
            ->withSearchKeyWords(["osv", "landing", "zeitleiste", "geschichte", "chronik"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("titel")->withDefaultValue("")->withName("Überschrift");
        $settings->createText("untertitel")->withDefaultValue("")->withName("Unterzeile (optional)");

        $stationen = $settings->createVerticalContainer("stationen")
            ->withList(1)
            ->withName("Station");
        $stationen->children->createText("marke")->withDefaultValue("")->withName("Jahr oder Stichwort (groß)");
        $stationen->children->createTextarea("text")->withDefaultValue("")->withName("Text");

        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }
}
