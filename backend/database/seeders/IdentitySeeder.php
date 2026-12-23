<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\PartnerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class IdentitySeeder extends Seeder
{
    /**
     * Seed baseline accounts for local development (1 admin, 1 partner, 1 customer).
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@lokasiq.test'],
            [
                'name' => 'Dimas Pratama',
                'password' => 'password123',
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ],
        );

        $partner = User::query()->updateOrCreate(
            ['email' => 'mitra@lokasiq.test'],
            [
                'name' => 'Raka Pradana',
                'password' => 'password123',
                'role' => UserRole::Partner,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ],
        );

        PartnerProfile::query()->updateOrCreate(
            ['user_id' => $partner->id],
            [
                'bio' => 'Praktisi coffee shop & kurasi lokasi Jabodetabek untuk konsep takeaway dan dine-in.',
                'supported_concepts' => ['takeaway', 'dine_in'],
                'accepting_offers' => true,
                'max_active_orders' => 2,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'pelanggan@lokasiq.test'],
            [
                'name' => 'Nara Aditya',
                'password' => 'password123',
                'role' => UserRole::Customer,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ],
        );
    }
}
