<?php

namespace App\Models;

use App\Enums\PartnerAssignmentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_id',
    'partner_id',
    'partner_offer_id',
    'status',
    'started_at',
    'ended_at',
    'revoked_by',
    'revocation_reason',
])]
class PartnerAssignment extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PartnerAssignmentStatus::class,
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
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

    public function offer(): BelongsTo
    {
        return $this->belongsTo(PartnerOffer::class, 'partner_offer_id');
    }

    public function revoker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    public function analyses(): HasMany
    {
        return $this->hasMany(Analysis::class, 'assignment_id');
    }

    public function isActive(): bool
    {
        return $this->status === PartnerAssignmentStatus::Active;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', PartnerAssignmentStatus::Active->value);
    }
}
