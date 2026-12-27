<?php

namespace Suceleste\Steam\Games;

use Suceleste\Steam\SteamClient;

class Games
{
    public function __construct(
        private SteamClient $client,
    ) {}

    /**
     * @return OwnedGame[]|null
     */
    public function ownedBy(string $steamId): ?array
    {
        $data = $this->client->get('IPlayerService/GetOwnedGames/v1', [
            'steamid' => $steamId,
            'include_appinfo' => 1,
            'include_played_free_games' => 1,
        ]);

        $games = $data['response']['games'] ?? [];

        $gameCount = $data['response']['game_count'] ?? null;

        if (is_null($gameCount)) {
            return null;
        }

        if ($gameCount === 0) {
            return [];
        }

        return array_map(
            fn (array $game) => OwnedGame::fromArray($game),
            $games,
        );
    }
}
