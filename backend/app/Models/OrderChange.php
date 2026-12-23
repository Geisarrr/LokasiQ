<?php

namespace App\Models;

use App\Enums\OrderChangeStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'proposed_by',
    'accepted_by',
    'new_brief_version_id',
    'change_type',
    'status',
    'reason',
    'before_snapshot',
    'after_snapshot',
    'proposed_at',
    'accepted_at',
])]
class OrderChange extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderChangeStatus::class,
            'before_snapshot' => 'array',
            'after_snapshot' => 'array',
            'proposed_at' => 'datetime',
            'accepted_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function accepter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by');
    }

    public function newBriefVersion(): BelongsTo
    {
        return $this->belongsTo(BriefVersion::class, 'new_brief_version_id');
    }
}
