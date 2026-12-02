<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;

class TextFaktenWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.v031.TextFakten";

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

        $settings->createText("bild")->withDefaultValue("")->withName("Bild neben dem Text: Adresse (https://…, optional)");
        $settings->createText("bildAlt")->withDefaultValue("")->withName("Bild: Alternativtext");
        $settings->createText("bildAusschnitt")->withDefaultValue("")->withName("Bild: Ausschnitt (z. B. 50% 35%, leer = Mitte)");

        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }
}
