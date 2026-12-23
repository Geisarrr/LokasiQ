<?php

namespace App\Enums;

enum ConversationChannel: string
{
    case CustomerAdmin = 'customer_admin';
    case AdminPartner = 'admin_partner';

    public function label(): string
    {
        return match ($this) {
            self::CustomerAdmin => 'Percakapan Pelanggan & Admin',
            self::AdminPartner => 'Catatan Internal Admin & Mitra',
        };
    }
}
