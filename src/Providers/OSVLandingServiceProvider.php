<?php

namespace OSVLanding\Providers;

use Plenty\Modules\ShopBuilder\Contracts\ContentWidgetRepositoryContract;
use Plenty\Plugin\ServiceProvider;
use OSVLanding\Widgets\EinstiegWidget;
use OSVLanding\Widgets\TextFaktenWidget;
use OSVLanding\Widgets\GalerieWidget;
use OSVLanding\Widgets\AbschlussWidget;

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
    }
}
