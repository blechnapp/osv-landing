<?php

namespace OSVLanding\Providers;

use Plenty\Modules\ShopBuilder\Contracts\ContentWidgetRepositoryContract;
use Plenty\Plugin\ServiceProvider;
use OSVLanding\Widgets\EinstiegWidget;
use OSVLanding\Widgets\TextFaktenWidget;
use OSVLanding\Widgets\GalerieWidget;
use OSVLanding\Widgets\AbschlussWidget;
use OSVLanding\Widgets\KennzahlenWidget;
use OSVLanding\Widgets\ZeitleisteWidget;
use OSVLanding\Widgets\BildmosaikWidget;
use OSVLanding\Widgets\VorschauWidget;
use OSVLanding\Widgets\ArtikelkartenWidget;

class OSVLandingServiceProvider extends ServiceProvider
{
    public function register()
    {
    }

    public function boot()
    {
        // Eigene ShopBuilder-Bausteine anmelden (wie Ceres in TemplateServiceProvider::boot). Nur registerWidget, kein overrideWidget.
        /** @var ContentWidgetRepositoryContract $widgetRepository */
        $widgetRepository = pluginApp(ContentWidgetRepositoryContract::class);
        $widgetRepository->registerWidget(EinstiegWidget::class);
        $widgetRepository->registerWidget(TextFaktenWidget::class);
        $widgetRepository->registerWidget(GalerieWidget::class);
        $widgetRepository->registerWidget(AbschlussWidget::class);
        $widgetRepository->registerWidget(KennzahlenWidget::class);
        $widgetRepository->registerWidget(ZeitleisteWidget::class);
        $widgetRepository->registerWidget(BildmosaikWidget::class);
        $widgetRepository->registerWidget(VorschauWidget::class);
        $widgetRepository->registerWidget(ArtikelkartenWidget::class);
    }
}
