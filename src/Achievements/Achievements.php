<?php

namespace Suceleste\Steam\Achievements;

use Suceleste\Steam\SteamClient;

class Achievements
{
    public function __construct(
        private SteamClient $client,
    ) {}

    /**
     * @return PlayerAchievement[]|null
     */
    public function forPlayer(string $steamId, int $appId, string $lang = 'english'): ?array
    {
        $player = $this->client->get('ISteamUserStats/GetPlayerAchievements/v1', [
            'steamid' => $steamId,
            'appid' => $appId,
            'l' => $lang,
        ]);

        $game = $this->client->get('ISteamUserStats/GetSchemaForGame/v2', [
            'appid' => $appId,
            'l' => $lang,
        ]);

        $success = $player['playerstats']['success'] ?? false;

        if (! $success) {
            return null;
        }

        $achievements = [];
        foreach ($player['playerstats']['achievements'] ?? [] as $ach) {
            $achievements[$ach['apiname']] = $ach;
        }

        return array_map(
            fn (array $achievement) => PlayerAchievement::fromArray($achievements[$achievement['name']] ?? [
                'apiname' => $achievement['name'],
                'achieved' => 0,
                'unlocktime' => 0,
            ], $achievement),
            $game['game']['availableGameStats']['achievements'] ?? [],
        );

    }

    /**
     * @return AchievementRarity[]
     */
    public function globalPercent(int $appId): array
    {
        $data = $this->client->get('ISteamUserStats/GetGlobalAchievementPercentagesForApp/v2', [
            'gameid' => $appId,
        ]);

        return array_map(
            fn (array $ach) => AchievementRarity::fromArray($ach),
            $data['achievementpercentages']['achievements'] ?? []
        );
    }
}
