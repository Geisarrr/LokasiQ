<?php

namespace App\Models;

use App\Enums\SupportRequestStatus;
use App\Enums\SupportRequestType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'order_id',
    'requested_by',
    'report_id',
    'appointment_id',
    'type',
    'status',
    'description',
    'eligibility_snapshot',
    'resolution_notes',
    'customer_decision',
    'customer_decided_at',
    'resolved_by',
    'resolved_at',
])]
class SupportRequest extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => SupportRequestType::class,
            'status' => SupportRequestStatus::class,
            'eligibility_snapshot' => 'array',
            'customer_decided_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(ConsultationAppointment::class, 'appointment_id');
    }

    public function replacementSearch(): HasOne
    {
        return $this->hasOne(ReplacementSearch::class);
    }
}
