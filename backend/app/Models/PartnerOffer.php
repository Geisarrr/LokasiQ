<?php

namespace App\Models;

use App\Enums\PartnerOfferStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'order_id',
    'partner_id',
    'offered_by',
    'sequence_number',
    'status',
    'offered_at',
    'expires_at',
    'responded_at',
    'decline_reason',
])]
class PartnerOffer extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sequence_number' => 'integer',
            'status' => PartnerOfferStatus::class,
            'offered_at' => 'datetime',
            'expires_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'partner_id');
    }

    public function offeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'offered_by');
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(PartnerAssignment::class);
    }

    public function isExpired(): bool
    {
        return $this->status === PartnerOfferStatus::Expired
            || ($this->status === PartnerOfferStatus::Offered && $this->expires_at->isPast());
    }
}
