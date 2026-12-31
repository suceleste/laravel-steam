<?php

use Illuminate\Support\Facades\Http;
use Suceleste\Steam\Achievements\AchievementRarity;
use Suceleste\Steam\Achievements\Achievements;
use Suceleste\Steam\Achievements\PlayerAchievement;

it('merges player achievements with the game schema', function () {
    Http::fake([
        '*/ISteamUserStats/GetPlayerAchievements/v1*' => Http::response([
            'playerstats' => [
                'steamID' => '76561198000000000',
                'gameName' => 'Counter-Strike 2',
                'achievements' => [
                    [
                        'apiname' => 'WIN_BOMB_PLANT',
                        'achieved' => 1,
                        'unlocktime' => 1700000000,
                    ],
                    [
                        'apiname' => 'WIN_PISTOLROUNDS',
                        'achieved' => 0,
                        'unlocktime' => 0,
                    ],
                ],
                'success' => true,
            ],
        ]),
        '*/ISteamUserStats/GetSchemaForGame/v2*' => Http::response([
            'game' => [
                'gameName' => 'Counter-Strike 2',
                'availableGameStats' => [
                    'achievements' => [
                        [
                            'name' => 'WIN_BOMB_PLANT',
                            'displayName' => 'Plant the Bomb',
                            'description' => 'Win a round by planting the bomb',
                            'icon' => 'https://example.com/win_bomb_plant.jpg',
                            'icongray' => 'https://example.com/win_bomb_plant_gray.jpg',
                        ],
                        [
                            'name' => 'WIN_PISTOLROUNDS',
                            'displayName' => 'Pistol Master',
                            'description' => '',
                            'icon' => 'https://example.com/win_pistolrounds.jpg',
                            'icongray' => 'https://example.com/win_pistolrounds_gray.jpg',
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $achievements = app(Achievements::class)->forPlayer('76561198000000000', 730);

    expect($achievements)->toHaveCount(2)
        ->and($achievements[0])->toBeInstanceOf(PlayerAchievement::class)
        ->and($achievements[0]->apiName)->toBe('WIN_BOMB_PLANT')
        ->and($achievements[0]->name)->toBe('Plant the Bomb')
        ->and($achievements[0]->achieved)->toBeTrue()
        ->and($achievements[0]->unlockedTime)->toBe(1700000000)
        ->and($achievements[1]->achieved)->toBeFalse()
        ->and($achievements[1]->unlockedTime)->toBeNull();
});

it('returns null when the player details are private', function () {
    Http::fake([
        '*/ISteamUserStats/GetPlayerAchievements/v1*' => Http::response([
            'playerstats' => [
                'error' => 'Profile is not public',
                'success' => false,
            ],
        ]),
        '*/ISteamUserStats/GetSchemaForGame/v2*' => Http::response([
            'game' => [
                'availableGameStats' => [
                    'achievements' => [],
                ],
            ],
        ]),
    ]);

    $achievements = app(Achievements::class)->forPlayer('76561198000000000', 730);

    expect($achievements)->toBeNull();
});

it('returns schema achievements missing on the player side as locked', function () {
    Http::fake([
        '*/ISteamUserStats/GetPlayerAchievements/v1*' => Http::response([
            'playerstats' => [
                'steamID' => '76561198000000000',
                'gameName' => 'Counter-Strike 2',
                'achievements' => [],
                'success' => true,
            ],
        ]),
        '*/ISteamUserStats/GetSchemaForGame/v2*' => Http::response([
            'game' => [
                'gameName' => 'Counter-Strike 2',
                'availableGameStats' => [
                    'achievements' => [
                        [
                            'name' => 'NEW_ACHIEVEMENT',
                            'displayName' => 'Fresh Start',
                            'description' => 'Added after release',
                            'icon' => 'https://example.com/new_achievement.jpg',
                            'icongray' => 'https://example.com/new_achievement_gray.jpg',
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $achievements = app(Achievements::class)->forPlayer('76561198000000000', 730);

    expect($achievements)->toHaveCount(1)
        ->and($achievements[0]->apiName)->toBe('NEW_ACHIEVEMENT')
        ->and($achievements[0]->name)->toBe('Fresh Start')
        ->and($achievements[0]->achieved)->toBeFalse()
        ->and($achievements[0]->unlockedTime)->toBeNull();
});

it('returns global achievement percentages', function () {
    Http::fake([
        '*/ISteamUserStats/GetGlobalAchievementPercentagesForApp/v2*' => Http::response([
            'achievementpercentages' => [
                'achievements' => [
                    [
                        'name' => 'WIN_BOMB_PLANT',
                        'percent' => 42.7,
                    ],
                    [
                        'name' => 'WIN_PISTOLROUNDS',
                        'percent' => 3,
                    ],
                ],
            ],
        ]),
    ]);

    $rarities = app(Achievements::class)->globalPercent(730);

    expect($rarities)->toHaveCount(2)
        ->and($rarities[0])->toBeInstanceOf(AchievementRarity::class)
        ->and($rarities[0]->apiName)->toBe('WIN_BOMB_PLANT')
        ->and($rarities[0]->percent)->toBe(42.7)
        ->and($rarities[1]->percent)->toBe(3.0);
});

it('returns an empty array when the game has no achievements', function () {
    Http::fake([
        '*/ISteamUserStats/GetGlobalAchievementPercentagesForApp/v2*' => Http::response([
            'achievementpercentages' => [
                'achievements' => [],
            ],
        ]),
    ]);

    $rarities = app(Achievements::class)->globalPercent(730);

    expect($rarities)->toBe([]);
});
