<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;

class TextFaktenWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.TextFaktenWidget";

    public function getData()
    {
        return WidgetDataFactory::make("OSVLanding::TextFaktenWidget")
            ->withLabel("OSV Landing: Text mit Fakten")
            ->withPreviewImageUrl("/images/widgets/text.svg")
            ->withType(WidgetTypes::STATIC)
            ->withCategory(WidgetCategories::TEXT)
            ->withPosition(1020)
            ->withSearchKeyWords(["osv", "landing", "text", "fakten"])
            ->toArray();
    }

    public function getSettings()
    {
        /** @var WidgetSettingsFactory $settings */
        $settings = pluginApp(WidgetSettingsFactory::class);

        $settings->createText("titel")->withDefaultValue("")->withName("Überschrift");
        $settings->createTextarea("text")->withDefaultValue("")->withName("Text (Leerzeile = neuer Absatz)");

        $fakten = $settings->createVerticalContainer("fakten")
            ->withList(1)
            ->withName("Fakt");
        $fakten->children->createText("bezeichnung")->withDefaultValue("")->withName("Bezeichnung");
        $fakten->children->createText("wert")->withDefaultValue("")->withName("Wert");

        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }
}
