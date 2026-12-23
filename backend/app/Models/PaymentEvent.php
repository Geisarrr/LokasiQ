<?php

namespace App\Models;

use App\Enums\PaymentEventStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'payment_id',
    'refund_id',
    'provider',
    'event_type',
    'deduplication_key',
    'signature_valid',
    'processing_status',
    'payload',
    'provider_occurred_at',
    'received_at',
    'processed_at',
])]
class PaymentEvent extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'signature_valid' => 'boolean',
            'processing_status' => PaymentEventStatus::class,
            'payload' => 'array',
            'provider_occurred_at' => 'datetime',
            'received_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
