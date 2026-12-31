<?php

namespace Suceleste\Steam\Achievements;

final readonly class AchievementRarity
{
    public function __construct(
        public string $apiName,
        public float $percent,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            apiName: $data['name'],
            percent: $data['percent'],
        );
    }
}
