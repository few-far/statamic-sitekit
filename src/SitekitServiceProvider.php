<?php

namespace FewFar\Sitekit;

use Illuminate\Support\ServiceProvider;

class SitekitServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->registerConfig();

        $this->app->booting(function () {
            $this->registerServiceProviders();
        });
    }

    public function registerConfig()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/sitekit.php', 'sitekit');
    }

    public function registerServiceProviders()
    {
        foreach (config('sitekit.providers', []) as $provider) {
            $this->app->register(
                $this->app->make($provider, [ 'app' => $this->app ])
            );
        }
    }
}
