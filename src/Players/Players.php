<?php

namespace Suceleste\Steam\Players;

use Suceleste\Steam\SteamClient;

class Players
{
    public function __construct(private SteamClient $client) {}

    public function find(string $steamId): ?PlayerProfile
    {
        $data = $this->client->get('ISteamUser/GetPlayerSummaries/v2', ['steamids' => $steamId]);
        $player = $data['response']['players'][0] ?? null;

        return $player === null ? null : PlayerProfile::fromArray($player);
    }
}
