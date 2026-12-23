<?php

namespace App\Enums;

enum AnalysisStatus: string
{
    case Draft = 'draft';
    case NeedsFix = 'needs_fix';
    case Approved = 'approved';
    case Published = 'published';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf Analisis',
            self::NeedsFix => 'Perlu Perbaikan Data',
            self::Approved => 'Siap Diterbitkan',
            self::Published => 'Sudah Terbit',
        };
    }
}
