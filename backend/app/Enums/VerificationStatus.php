<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case Found = 'found';
    case Unconfirmed = 'unconfirmed';
    case ConfirmedAvailable = 'confirmed_available';
    case Unavailable = 'unavailable';
    case Expired = 'expired';

    public function isEligibleForFulfillment(): bool
    {
        return $this === self::ConfirmedAvailable;
    }

    public function label(): string
    {
        return match ($this) {
            self::Found => 'Ditemukan',
            self::Unconfirmed => 'Belum Terkonfirmasi',
            self::ConfirmedAvailable => 'Terkonfirmasi Tersedia',
            self::Unavailable => 'Tidak Tersedia',
            self::Expired => 'Kedaluwarsa',
        };
    }
}
