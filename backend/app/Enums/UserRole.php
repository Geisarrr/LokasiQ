<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Admin = 'admin';
    case Partner = 'partner';

    public function homeRoute(): string
    {
        return match ($this) {
            self::Customer => 'customer.home',
            self::Admin => 'admin.home',
            self::Partner => 'partner.home'
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Customer => 'Pelanggan',
            self::Admin => 'Admin',
            self::Partner => 'Partner'
        };
    }
}
