<?php

namespace App\Enums;

enum SupportRequestType: string
{
    case Correction = 'correction';
    case Replacement = 'replacement';
    case Cancellation = 'cancellation';
    case Reschedule = 'reschedule';
    case PartnerFailure = 'partner_failure';
    case LateDelivery = 'late_delivery';

    public function label(): string
    {
        return match ($this) {
            self::Correction => 'Koreksi Laporan',
            self::Replacement => 'Pencarian Pengganti Properti',
            self::Cancellation => 'Pembatalan Pesanan',
            self::Reschedule => 'Penjadwalan Ulang Konsultasi',
            self::PartnerFailure => 'Kendala Mitra',
            self::LateDelivery => 'Keterlambatan Laporan',
        };
    }
}
