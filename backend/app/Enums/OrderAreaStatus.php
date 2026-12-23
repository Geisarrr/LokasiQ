<?php

namespace App\Enums;

enum OrderAreaStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Selected = 'selected';
    case Rejected = 'rejected';
    case Superseded = 'superseded';

    public function isVisibleToCustomer(): bool
    {
        return $this !== self::Draft;
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf Internal',
            self::Sent => 'Dikirim ke Pelanggan',
            self::Selected => 'Dipilih Pelanggan',
            self::Rejected => 'Tidak Dipilih',
            self::Superseded => 'Digantikan Putaran Baru',
        };
    }
}
