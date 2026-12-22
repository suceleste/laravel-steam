<?php 

use Suceleste\Steam\Players\Players;

it('registers the players module in the container', function () {
    $players = $this->app->make(Players::class);

    expect($players)->toBeInstanceOf(Players::class);
});