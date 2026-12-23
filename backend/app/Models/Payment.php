<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_id',
    'provider',
    'merchant_reference',
    'provider_reference',
    'payment_method',
    'amount_idr',
    'currency',
    'status',
    'checkout_url',
    'expires_at',
    'settled_at',
    'allocated_at',
    'reconciliation_flagged_at',
    'reconciliation_reason',
])]
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_idr' => 'integer',
            'status' => PaymentStatus::class,
            'expires_at' => 'datetime',
            'settled_at' => 'datetime',
            'allocated_at' => 'datetime',
            'reconciliation_flagged_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PaymentEvent::class)->orderBy('received_at');
    }

    public function isAllocated(): bool
    {
        return $this->allocated_at !== null;
    }

    public function isFlaggedForReconciliation(): bool
    {
        return $this->reconciliation_flagged_at !== null;
    }
}
