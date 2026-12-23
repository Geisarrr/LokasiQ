<?php

namespace App\Enums;

enum ReplacementSearchStatus: string
{
    case InProgress = 'in_progress';
    case Fulfilled = 'fulfilled';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::InProgress => 'Sedang Mencari Pengganti',
            self::Fulfilled => 'Pengganti Terpenuhi',
            self::Failed => 'Pencarian Pengganti Gagal',
        };
    }
}
