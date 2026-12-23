<?php

namespace App\Enums;

enum ReportType: string
{
    case Initial = 'initial';
    case Correction = 'correction';
    case Replacement = 'replacement';

    public function label(): string
    {
        return match ($this) {
            self::Initial => 'Laporan Awal',
            self::Correction => 'Laporan Koreksi',
            self::Replacement => 'Laporan Pengganti',
        };
    }
}
