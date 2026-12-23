<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Database\Factories\PropertyVerificationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_property_id',
    'property_listing_id',
    'verified_by',
    'status',
    'quoted_rent_idr',
    'rent_period',
    'annual_rent_idr',
    'conversion_rule',
    'area_sqm',
    'mandatory_checks',
    'mandatory_passed',
    'verification_method',
    'respondent_name',
    'verified_at',
    'limitations_note',
    'property_snapshot',
    'recorded_at',
])]
class PropertyVerification extends Model
{
    /** @use HasFactory<PropertyVerificationFactory> */
    use HasFactory;

    public const CREATED_AT = 'recorded_at';

    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => VerificationStatus::class,
            'quoted_rent_idr' => 'integer',
            'annual_rent_idr' => 'integer',
            'area_sqm' => 'float',
            'mandatory_checks' => 'array',
            'mandatory_passed' => 'boolean',
            'verified_at' => 'datetime',
            'property_snapshot' => 'array',
            'recorded_at' => 'datetime',
        ];
    }

    public function orderProperty(): BelongsTo
    {
        return $this->belongsTo(OrderProperty::class);
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(PropertyListing::class, 'property_listing_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isEligibleForFulfillment(): bool
    {
        return $this->status->isEligibleForFulfillment() && $this->mandatory_passed;
    }
}
