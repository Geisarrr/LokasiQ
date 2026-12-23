<?php

namespace App\Enums;

enum RefundStatus: string
{
    case Proposed = 'proposed';
    case PendingApproval = 'pending_approval';
    case Approved = 'approved';
    case Requested = 'requested';
    case Succeeded = 'succeeded';
    case Failed = 'failed';
    case Rejected = 'rejected';

    public function reservesFunds(): bool
    {
        return in_array($this, [
            self::Approved,
            self::Requested,
            self::Succeeded,
        ], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Proposed => 'Diusulkan Sistem',
            self::PendingApproval => 'Menunggu Persetujuan Admin',
            self::Approved => 'Disetujui Admin',
            self::Requested => 'Diminta ke Gateway',
            self::Succeeded => 'Dana Berhasil Dikembalikan',
            self::Failed => 'Gagal di Gateway (Perlu Tindak Lanjut)',
            self::Rejected => 'Ditolak',
        };
    }
}
