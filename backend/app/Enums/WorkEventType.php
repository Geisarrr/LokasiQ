<?php

namespace App\Enums;

enum WorkEventType: string
{
    case Started = 'started';
    case Completed = 'completed';
    case CorrectionNote = 'correction_note';

    public function label(): string
    {
        return match ($this) {
            self::Started => 'Pekerjaan Dimulai',
            self::Completed => 'Pekerjaan Selesai',
            self::CorrectionNote => 'Catatan Koreksi',
        };
    }
}
