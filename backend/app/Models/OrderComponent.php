<?php

namespace App\Models;

use Database\Factories\OrderComponentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_id',
    'package_component_id',
    'code',
    'name',
    'description',
    'price_idr',
    'sort_order',
    'created_at',
])]
class OrderComponent extends Model
{
    /** @use HasFactory<OrderComponentFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_idr' => 'integer',
            'sort_order' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function packageComponent(): BelongsTo
    {
        return $this->belongsTo(PackageComponent::class);
    }

    public function workEvents(): HasMany
    {
        return $this->hasMany(WorkEvent::class)->orderBy('recorded_at');
    }
}
