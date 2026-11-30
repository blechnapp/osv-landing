<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;

class AbschlussWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.AbschlussWidget";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::AbschlussWidget")
            ->withLabel("OSV Landing: Abschluss")
            ->withPreviewImageUrl("/images/widgets/text.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::TEXT)
            ->withPosition(1040)
            ->withSearchKeyWords(["osv", "landing", "abschluss", "marke"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("kennzeile")->withDefaultValue("")->withName("Kennzeile (klein, gold)");
        $settings->createTextarea("text")->withDefaultValue("")->withName("Text");

        return $settings->toArray();
    }
}
