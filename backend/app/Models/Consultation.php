<?php

namespace App\Models;

use App\Enums\AppointmentReason;
use App\Enums\ConsultationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_id',
    'order_component_id',
    'status',
    'duration_minutes',
    'completed_at',
])]
class Consultation extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ConsultationStatus::class,
            'duration_minutes' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(OrderComponent::class, 'order_component_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(ConsultationAppointment::class)->orderBy('id');
    }

    public function hasUsedStandardReschedule(): bool
    {
        return $this->appointments()
            ->where('reason', AppointmentReason::StandardReschedule->value)
            ->whereNotNull('confirmed_at')
            ->exists();
    }

    public function hasUsedCustomerException(): bool
    {
        return $this->appointments()
            ->where('reason', AppointmentReason::CustomerException->value)
            ->whereNotNull('confirmed_at')
            ->exists();
    }
}
