<?php

namespace OSVLanding\Widgets;

use Ceres\Widgets\Helper\BaseWidget;
use Ceres\Widgets\Helper\Factories\WidgetDataFactory;
use Ceres\Widgets\Helper\Factories\WidgetSettingsFactory;
use Ceres\Widgets\Helper\WidgetCategories;
use Ceres\Widgets\Helper\WidgetTypes;
use Plenty\Modules\Authorization\Services\AuthHelper;
use Plenty\Modules\Item\Variation\Contracts\VariationSearchRepositoryContract;
use Plenty\Modules\Webshop\ItemSearch\SearchPresets\VariationList;
use Plenty\Modules\Webshop\ItemSearch\Services\ItemSearchService;
use Plenty\Plugin\CachingRepository;

class EinstiegWidget extends BaseWidget
{
    protected $template = "OSVLanding::Widgets.EinstiegWidget";

    const CACHE_MINUTEN = 10;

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
        $settings->createText("buttonArtikel")->withDefaultValue("")->withName("Button: Artikel (Variantennummer, z. B. 1S504F27). Ist der Artikel nicht mehr im Shop, verschwindet der Button.");
        $settings->createText("buttonZiel")->withDefaultValue("")->withName("Button: Ziel-Adresse (nur wenn kein Artikel eingetragen)");
        $settings->createText("bild")->withDefaultValue("")->withName("Bild: Adresse (https://…)");
        $settings->createText("bildAlt")->withDefaultValue("")->withName("Bild: Alternativtext");
        $settings->createText("anker")->withDefaultValue("")->withName("Anker dieses Bausteins (ohne #, optional)");

        return $settings->toArray();
    }

    /**
     * Button-Ziel: Bei eingetragener Variantennummer kommt die Adresse aus der Shop-Suche. Liefert die Suche nichts
     * (Variante inaktiv oder nicht sichtbar), gibt es keinen Button, damit nie auf eine Fehlerseite verlinkt wird.
     * Muster wie OSVBadges (Aktionskachel), live seit 27.11.2026.
     */
    protected function getTemplateData($widgetSettings, $isPreview)
    {
        $nummer = trim((string)($widgetSettings['buttonArtikel']['mobile'] ?? ''));
        $ziel = trim((string)($widgetSettings['buttonZiel']['mobile'] ?? ''));
        if ($nummer === '') {
            return ['buttonUrl' => $ziel, 'artikelFehlt' => false];
        }
        $url = $this->artikelUrl($nummer);
        return ['buttonUrl' => $url, 'artikelFehlt' => $url === ''];
    }

    private function artikelUrl(string $nummer): string
    {
        /** @var CachingRepository $cache */
        $cache = pluginApp(CachingRepository::class);
        $schluessel = 'OSVLanding_url_' . md5($nummer);
        $gemerkt = $cache->get($schluessel);
        if (is_string($gemerkt) && $gemerkt !== '') {
            return $gemerkt;
        }
        $url = '';
        try {
            /** @var AuthHelper $auth */
            $auth = pluginApp(AuthHelper::class);
            $vid = (int)$auth->processUnguarded(function () use ($nummer) {
                /** @var VariationSearchRepositoryContract $repo */
                $repo = pluginApp(VariationSearchRepositoryContract::class);
                $repo->setFilters(['numberExact' => $nummer]);
                foreach ($repo->search()->getResult() as $v) {
                    $v = is_array($v) ? $v : (is_object($v) ? $v->toArray() : []);
                    if ((string)($v['number'] ?? '') === $nummer) {
                        return (int)($v['id'] ?? 0);
                    }
                }
                return 0;
            });
            if ($vid > 0) {
                /** @var ItemSearchService $suche */
                $suche = pluginApp(ItemSearchService::class);
                $ergebnis = $suche->getResult(VariationList::getSearchFactory(['variationIds' => [$vid], 'itemsPerPage' => 1]));
                $d = $ergebnis['documents'][0]['data'] ?? [];
                if (count($d) && ($d['texts']['urlPath'] ?? '') !== '') {
                    $url = '/' . $d['texts']['urlPath'] . '_' . ($d['item']['id'] ?? 0) . '_' . $vid . '/';
                }
            }
        } catch (\Throwable $fehler) {
            $url = '';
        }
        if ($url !== '') {
            $cache->put($schluessel, $url, self::CACHE_MINUTEN);
        }
        return $url;
    }
}
