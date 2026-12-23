<?php

namespace Database\Factories;

use App\Enums\VerificationStatus;
use App\Models\OrderProperty;
use App\Models\PropertyListing;
use App\Models\PropertyVerification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PropertyVerification>
 */
class PropertyVerificationFactory extends Factory
{
    protected $model = PropertyVerification::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_property_id' => OrderProperty::factory(),
            'property_listing_id' => PropertyListing::factory(),
            'verified_by' => User::factory()->admin(),
            'status' => VerificationStatus::ConfirmedAvailable,
            'quoted_rent_idr' => 115_000_000,
            'rent_period' => 'yearly',
            'annual_rent_idr' => 115_000_000,
            'conversion_rule' => 'yearly_direct',
            'area_sqm' => 65.0,
            'mandatory_checks' => [
                'budget_fit' => ['passed' => true, 'evidence' => 'Rp115 jt/tahun <= batas Rp140 jt'],
                'area_fit' => ['passed' => true, 'evidence' => '65 m2 >= minimal 45 m2'],
            ],
            'mandatory_passed' => true,
            'verification_method' => 'whatsapp_confirmation',
            'respondent_name' => 'Agen Resmi',
            'verified_at' => now(),
            'limitations_note' => 'Konfirmasi jarak jauh dari pihak listing; bukan audit legalitas fisik.',
            'property_snapshot' => [
                'name' => 'Ruko Contoh',
                'address' => 'Jl. Melawai Raya No. 12',
                'city' => 'Jakarta Selatan',
                'latitude' => -6.2451,
                'longitude' => 106.8049,
                'coordinate_precision' => 'exact',
                'contact' => ['contact_share_allowed' => false, 'source_url' => 'https://listings.example.test/1'],
            ],
            'recorded_at' => now(),
        ];
    }
}
