<?php

namespace Suceleste\Steam;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Client\Factory;

class SteamServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/steam.php', 'steam');

        $this->app->singleton(SteamClient::class, function ($app) {
            $factory = $app->make(Factory::class);
            $config = $app->make('config');

            return new SteamClient($factory, $config->get('steam.api_key'));
        });
    }
}
