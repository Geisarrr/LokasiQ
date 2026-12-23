<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'actor_id',
    'event_type',
    'subject_type',
    'subject_id',
    'correlation_id',
    'reason',
    'payload',
    'recorded_at',
])]
class AuditEvent extends Model
{
    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'recorded_at' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * Record an append-only audit event.
     *
     * @param  array<string, mixed>|null  $payload
     */
    public static function record(
        string $eventType,
        ?User $actor = null,
        ?Model $subject = null,
        ?int $orderId = null,
        ?string $reason = null,
        ?array $payload = null,
        ?string $correlationId = null,
    ): self {
        return self::query()->create([
            'order_id' => $orderId,
            'actor_id' => $actor?->getKey(),
            'event_type' => $eventType,
            'subject_type' => $subject !== null ? $subject->getMorphClass() : null,
            'subject_id' => $subject?->getKey(),
            'correlation_id' => $correlationId,
            'reason' => $reason,
            'payload' => $payload,
            'recorded_at' => now(),
        ]);
    }
}
