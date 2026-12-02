<?php

namespace OSVLanding\Helper;

use Plenty\Modules\Authorization\Services\AuthHelper;
use Plenty\Modules\Item\Variation\Contracts\VariationSearchRepositoryContract;
use Plenty\Modules\Webshop\ItemSearch\SearchPresets\VariationList;
use Plenty\Modules\Webshop\ItemSearch\Services\ItemSearchService;
use Plenty\Plugin\CachingRepository;

/**
 * Shop-Adresse eines Artikels aus der Variantennummer. Liefert die Webshop-Suche nichts (Variante inaktiv oder nicht
 * sichtbar), kommt ein leerer Text zurück, damit nie auf eine Fehlerseite verlinkt wird.
 * Bis 0.2.3 in EinstiegWidget, seit 0.3.0 hier, weil Vorschau und Artikelkarten es auch brauchen.
 */
class ArtikelAdresse
{
    const CACHE_MINUTEN = 10;

    public function url(string $nummer): string
    {
        $nummer = trim($nummer);
        if ($nummer === '') {
            return '';
        }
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
