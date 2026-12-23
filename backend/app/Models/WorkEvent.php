<?php

namespace App\Models;

use App\Enums\WorkEventType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_component_id',
    'actor_id',
    'event_type',
    'reason',
    'occurred_at',
    'recorded_at',
])]
class WorkEvent extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_type' => WorkEventType::class,
            'occurred_at' => 'datetime',
            'recorded_at' => 'datetime',
        ];
    }

    public function orderComponent(): BelongsTo
    {
        return $this->belongsTo(OrderComponent::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
