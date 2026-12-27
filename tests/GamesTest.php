<?php

use Illuminate\Http\Client\Factory;
use Suceleste\Steam\Games\Games;
use Suceleste\Steam\Games\OwnedGame;

it('returns the games of a player', function () {
    $http = $this->app->make(Factory::class);

    $http->fake([
        'api.steampowered.com/*' => $http->response([
            'response' => [
                'game_count' => 2,
                'games' => [
                    [
                        'appid' => 730,
                        'name' => 'Counter-Strike 2',
                        'playtime_forever' => 12345,
                        'img_icon_url' => 'a1b2c3d4e5f6a1b2c3d4e5f6a1b2c3d4e5f6a1b2',
                        'rtime_last_played' => 1735689600,
                    ],
                    [
                        'appid' => 570,
                        'name' => 'Dota 2',
                        'playtime_forever' => 0,
                        'img_icon_url' => 'f6e5d4c3b2a1f6e5d4c3b2a1f6e5d4c3b2a1f6e5',
                    ],
                ],
            ],
        ]),
    ]);

    $game = $this->app->make(Games::class);
    $games = $game->ownedBy('76561198881960478');

    expect($games)->toHaveCount(2)
        ->and($games[0])->toBeInstanceOf(OwnedGame::class)
        ->and($games[0]->name)->toBe('Counter-Strike 2');
});

it('returns null when game details are private', function () {
    $http = $this->app->make(Factory::class);

    $http->fake([
        'api.steampowered.com/*' => $http->response([
            'response' => [],
        ]),
    ]);

    $games = $this->app->make(Games::class)->ownedBy('76561198881960478');

    expect($games)->toBeNull();
});

it('returns an empty array for an empty library', function () {
    $http = $this->app->make(Factory::class);

    $http->fake([
        'api.steampowered.com/*' => $http->response([
            'response' => [
                'game_count' => 0,
            ],
        ]),
    ]);

    $games = $this->app->make(Games::class)->ownedBy('76561198881960478');

    expect($games)->toBeEmpty();
});
