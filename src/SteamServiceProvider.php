<?php

namespace Suceleste\Steam;

use Illuminate\Http\Client\Factory;
use Illuminate\Support\ServiceProvider;
use Suceleste\Steam\Achievements\Achievements;
use Suceleste\Steam\Games\Games;
use Suceleste\Steam\Players\Players;

class SteamServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/steam.php', 'steam');

        $this->app->singleton(SteamClient::class, function ($app) {
            $factory = $app->make(Factory::class);
            $config = $app->make('config');

            return new SteamClient($factory, $config->get('steam.api_key'));
        });

        $this->app->singleton(Players::class);
        $this->app->singleton(Games::class);
        $this->app->singleton(Achievements::class);
    }
}
