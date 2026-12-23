<?php

namespace App\Enums;

enum OrderChangeStatus: string
{
    case Proposed = 'proposed';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Proposed => 'Diusulkan',
            self::Accepted => 'Disetujui Pelanggan',
            self::Rejected => 'Ditolak',
            self::Expired => 'Kedaluwarsa',
        };
    }
}
