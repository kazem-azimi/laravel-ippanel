<?php

namespace KazemAzimi\IPPanel;

use Illuminate\Support\ServiceProvider;
use KazemAzimi\IPPanel\Http\CurlHttpClient;
use KazemAzimi\IPPanel\Http\HttpClient;

class IPPanelServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/ippanel.php', 'ippanel');

        $this->app->singleton(HttpClient::class, fn () => new CurlHttpClient());
        $this->app->singleton(IPPanel::class, fn ($app) => new IPPanel($app->make(HttpClient::class)));
        $this->app->alias(IPPanel::class, 'ippanel');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/ippanel.php' => config_path('ippanel.php'),
            ], 'ippanel-config');
        }
    }
}
