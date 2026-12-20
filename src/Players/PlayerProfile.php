<?php

namespace Suceleste\Steam\Players;

final readonly class PlayerProfile
{
    public function __construct(
        public string $steamId,
        public string $personaName,
        public string $profileUrl,
        public string $avatarFull,
        public int $communityVisibilityState,
        public int $personaState,

        public ?string $realName,
        public ?string $locCountryCode,
        public ?int $timeCreated,
        public ?int $lastLogoff,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            steamId: $data['steamid'],
            personaName: $data['personaname'],
            profileUrl: $data['profileurl'],
            avatarFull: $data['avatarfull'],
            communityVisibilityState: $data['communityvisibilitystate'],
            personaState: $data['personastate'],
            realName: $data['realname'] ?? null,
            locCountryCode: $data['loccountrycode'] ?? null,
            timeCreated: $data['timecreated'] ?? null,
            lastLogoff: $data['lastlogoff'] ?? null,
        );
    }
}
