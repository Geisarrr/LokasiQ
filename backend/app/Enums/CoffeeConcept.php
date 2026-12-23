<?php

namespace App\Enums;

enum CoffeeConcept: string
{
    case Takeaway = 'takeaway';
    case DineIn = 'dine_in';

    public function label(): string
    {
        return match ($this) {
            self::Takeaway => 'Takeaway',
            self::DineIn => 'Dine-in',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
