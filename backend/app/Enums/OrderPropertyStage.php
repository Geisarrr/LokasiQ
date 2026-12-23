<?php

namespace App\Enums;

enum OrderPropertyStage: string
{
    case Sourced = 'sourced';
    case Verifying = 'verifying';
    case Verified = 'verified';
    case Shortlisted = 'shortlisted';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Sourced => 'Ditemukan',
            self::Verifying => 'Proses Verifikasi',
            self::Verified => 'Terverifikasi',
            self::Shortlisted => 'Masuk Shortlist',
            self::Rejected => 'Ditolak',
        };
    }
}
