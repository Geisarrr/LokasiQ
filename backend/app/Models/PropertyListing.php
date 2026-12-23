<?php

namespace App\Models;

use Database\Factories\PropertyListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'property_id',
    'data_source_id',
    'external_reference',
    'source_url',
    'contact_name',
    'contact_channel',
    'contact_value',
    'contact_share_allowed',
    'contact_permission_source',
    'contact_permission_at',
    'stated_price_idr',
    'rent_period',
    'stated_area_sqm',
    'stated_details',
    'last_seen_at',
])]
class PropertyListing extends Model
{
    /** @use HasFactory<PropertyListingFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contact_share_allowed' => 'boolean',
            'contact_permission_at' => 'datetime',
            'stated_price_idr' => 'integer',
            'stated_area_sqm' => 'float',
            'stated_details' => 'array',
            'last_seen_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function dataSource(): BelongsTo
    {
        return $this->belongsTo(DataSource::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(PropertyVerification::class);
    }

    /**
     * Build a customer-safe contact snapshot obeying FR-31 & AC-38.
     *
     * @return array<string, mixed>
     */
    public function shareableContactSnapshot(): array
    {
        if (! $this->contact_share_allowed) {
            return [
                'contact_share_allowed' => false,
                'source_url' => $this->source_url,
            ];
        }

        return [
            'contact_share_allowed' => true,
            'contact_name' => $this->contact_name,
            'contact_channel' => $this->contact_channel,
            'contact_value' => $this->contact_value,
            'source_url' => $this->source_url,
        ];
    }
}
