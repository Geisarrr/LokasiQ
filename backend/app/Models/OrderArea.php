<?php

namespace App\Models;

use App\Enums\OrderAreaStatus;
use Database\Factories\OrderAreaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_id',
    'area_version_id',
    'recommendation_round',
    'status',
    'recommendation_snapshot',
    'reviewed_by',
    'sent_at',
    'selected_by',
    'selected_at',
    'rejection_reason',
])]
class OrderArea extends Model
{
    /** @use HasFactory<OrderAreaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recommendation_round' => 'integer',
            'status' => OrderAreaStatus::class,
            'recommendation_snapshot' => 'array',
            'sent_at' => 'datetime',
            'selected_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function areaVersion(): BelongsTo
    {
        return $this->belongsTo(AreaVersion::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function selector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'selected_by');
    }

    public function orderProperties(): HasMany
    {
        return $this->hasMany(OrderProperty::class);
    }

    public function scopeVisibleToCustomer(Builder $query): Builder
    {
        return $query->where('status', '!=', OrderAreaStatus::Draft->value);
    }
}
