<?php

namespace Suceleste\Steam\Games;

final readonly class OwnedGame
{
    public function __construct(
        public int $appId,
        public string $name,
        public int $playtimeForever,
        public string $imgIcon,

        public ?int $rtimeLastPlayed,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            appId: $data['appid'],
            name: $data['name'],
            playtimeForever: $data['playtime_forever'],
            imgIcon: $data['img_icon_url'],
            rtimeLastPlayed: $data['rtime_last_played'] ?? null
        );
    }
}
