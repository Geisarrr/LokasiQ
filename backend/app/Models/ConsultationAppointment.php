<?php

namespace App\Models;

use App\Enums\AppointmentReason;
use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'consultation_id',
    'assignment_id',
    'scheduled_by',
    'replaces_appointment_id',
    'reason',
    'status',
    'starts_at',
    'ends_at',
    'meeting_channel',
    'meeting_url',
    'requested_at',
    'customer_confirmed_at',
    'partner_confirmed_at',
    'confirmed_at',
    'attended_at',
    'summary_notes',
    'change_notes',
])]
class ConsultationAppointment extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reason' => AppointmentReason::class,
            'status' => AppointmentStatus::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'requested_at' => 'datetime',
            'customer_confirmed_at' => 'datetime',
            'partner_confirmed_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'attended_at' => 'datetime',
        ];
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(PartnerAssignment::class, 'assignment_id');
    }

    public function scheduler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    public function replacesAppointment(): BelongsTo
    {
        return $this->belongsTo(self::class, 'replaces_appointment_id');
    }
}
