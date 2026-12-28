<?php

namespace Suceleste\Steam\Achievements;

final readonly class PlayerAchievement
{
    public function __construct(
        public string $apiName,
        public bool $achieved,
        public ?int $unlockedTime,

        public string $name,
        public string $description,
        public string $iconUrl,
        public string $iconUrlGray,
    ) {}

    public static function fromArray(array $player, array $game): self
    {
        return new self(
            apiName: $player['apiname'],
            achieved: $player['achieved'] ? true : false,
            unlockedTime: $player['unlockedtime'] === 0 ? null : $player['unlocktime'],

            name: $game['displayName'],
            description: $game['description'],
            iconUrl: $game['icon'],
            iconUrlGray: $game['icongray']
        );
    }
}