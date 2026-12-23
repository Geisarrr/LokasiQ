<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Proposed = 'proposed';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case CustomerNoShow = 'customer_no_show';
    case PartnerFailed = 'partner_failed';

    public function label(): string
    {
        return match ($this) {
            self::Proposed => 'Diusulkan',
            self::Confirmed => 'Terkonfirmasi',
            self::Completed => 'Terlaksana',
            self::Cancelled => 'Dibatalkan',
            self::CustomerNoShow => 'Pelanggan Tidak Hadir',
            self::PartnerFailed => 'Mitra Tidak Hadir / Membatalkan',
        };
    }
}
