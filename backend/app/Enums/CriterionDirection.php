<?php

namespace App\Enums;

enum CriterionDirection: string
{
    case HigherIsBetter = 'higher_is_better';
    case LowerIsBetter = 'lower_is_better';
    case Contextual = 'contextual';

    public function label(): string
    {
        return match ($this) {
            self::HigherIsBetter => 'Lebih Tinggi Lebih Baik',
            self::LowerIsBetter => 'Lebih Rendah Lebih Baik',
            self::Contextual => 'Kontekstual (Alasan Mitra)',
        };
    }
}
