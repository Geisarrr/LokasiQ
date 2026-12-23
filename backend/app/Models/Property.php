<?php

namespace App\Models;

use App\Enums\CoordinatePrecision;
use App\Enums\PropertyCatalogStatus;
use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'canonical_code',
    'name',
    'address',
    'city',
    'unit_reference',
    'latitude',
    'longitude',
    'coordinate_precision',
    'status',
    'metadata',
])]
class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'coordinate_precision' => CoordinatePrecision::class,
            'status' => PropertyCatalogStatus::class,
            'metadata' => 'array',
        ];
    }

    public function listings(): HasMany
    {
        return $this->hasMany(PropertyListing::class);
    }

    public function orderProperties(): HasMany
    {
        return $this->hasMany(OrderProperty::class);
    }
}
