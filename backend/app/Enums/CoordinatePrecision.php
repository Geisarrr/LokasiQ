<?php

namespace App\Enums;

enum CoordinatePrecision: string
{
    case Exact = 'exact';
    case Street = 'street';
    case Approximate = 'approximate';

    public function requiresEstimateDisclaimer(): bool
    {
        return $this === self::Approximate;
    }

    public function label(): string
    {
        return match ($this) {
            self::Exact => 'Titik Akurat',
            self::Street => 'Tingkat Jalan',
            self::Approximate => 'Perkiraan',
        };
    }
}
