<?php

namespace App\Enums;

enum ConsultationStatus: string
{
    case PendingCoordination = 'pending_coordination';
    case Proposed = 'proposed';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case NeedsReschedule = 'needs_reschedule';
    case CustomerNoShow = 'customer_no_show';
    case PartnerFailed = 'partner_failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::PendingCoordination => 'Menunggu Koordinasi',
            self::Proposed => 'Jadwal Diusulkan',
            self::Confirmed => 'Terkonfirmasi',
            self::Completed => 'Selesai',
            self::NeedsReschedule => 'Perlu Jadwal Ulang',
            self::CustomerNoShow => 'Pelanggan Tidak Hadir',
            self::PartnerFailed => 'Mitra Membatalkan / Tidak Hadir',
            self::Refunded => 'Komponen Direfund',
        };
    }
}
