<?php

namespace Suceleste\Steam;

use Illuminate\Support\ServiceProvider;

class SteamServiceProvider extends ServiceProvider
{
    public function register() : void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/steam.php', 'steam');
    }
}