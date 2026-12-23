<?php

namespace App\Models;

use App\Enums\OrderPropertyStage;
use Database\Factories\OrderPropertyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'order_id',
    'property_id',
    'order_area_id',
    'stage',
    'rejection_reason',
    'replacement_search_id',
    'added_by',
])]
class OrderProperty extends Model
{
    /** @use HasFactory<OrderPropertyFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stage' => OrderPropertyStage::class,
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function primaryArea(): BelongsTo
    {
        return $this->belongsTo(OrderArea::class, 'order_area_id');
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(PropertyVerification::class)->orderByDesc('verified_at')->orderByDesc('id');
    }

    public function latestVerification(): HasOne
    {
        return $this->hasOne(PropertyVerification::class)->latestOfMany('id');
    }

    public function isEligibleForFulfillment(): bool
    {
        $latest = $this->latestVerification;

        if ($latest === null) {
            return false;
        }

        return $latest->isEligibleForFulfillment();
    }
}
