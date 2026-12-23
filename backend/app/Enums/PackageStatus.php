<?php

namespace App\Enums;

enum PackageStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Archived = 'archived';

    public function isPurchasable(): bool
    {
        return $this === self::Active;
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf (Belum Dijual)',
            self::Active => 'Aktif',
            self::Archived => 'Diarsipkan',
        };
    }
}
