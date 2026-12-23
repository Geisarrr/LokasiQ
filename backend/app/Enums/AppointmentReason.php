<?php

namespace App\Enums;

enum AppointmentReason: string
{
    case Initial = 'initial';
    case StandardReschedule = 'standard_reschedule';
    case CustomerException = 'customer_exception';
    case PartnerFailure = 'partner_failure';

    public function label(): string
    {
        return match ($this) {
            self::Initial => 'Jadwal Awal',
            self::StandardReschedule => 'Penjadwalan Ulang (>= 24 Jam)',
            self::CustomerException => 'Pengecualian Pelanggan (< 24 Jam / Tidak Hadir)',
            self::PartnerFailure => 'Penggantian Akibat Mitra',
        };
    }
}
