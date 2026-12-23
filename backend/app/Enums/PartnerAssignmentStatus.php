<?php

namespace App\Enums;

enum PartnerAssignmentStatus: string
{
    case Active = 'active';
    case Revoked = 'revoked';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Revoked => 'Dicabut',
            self::Completed => 'Selesai',
        };
    }
}
