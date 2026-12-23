<?php

namespace App\Models;

use App\Enums\OrderAreaStatus;
use App\Enums\OrderStatus;
use App\Enums\PartnerAssignmentStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'public_number',
    'customer_id',
    'brief_id',
    'initial_brief_version_id',
    'current_brief_version_id',
    'package_id',
    'total_price_idr',
    'currency',
    'status',
    'terms_snapshot',
    'analysis_input_revision',
    'paid_at',
    'sla_started_at',
    'area_choice_due_at',
    'original_report_due_at',
    'current_report_due_at',
    'first_report_published_at',
    'replacement_window_ends_at',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_price_idr' => 'integer',
            'status' => OrderStatus::class,
            'terms_snapshot' => 'array',
            'analysis_input_revision' => 'integer',
            'paid_at' => 'datetime',
            'sla_started_at' => 'datetime',
            'area_choice_due_at' => 'datetime',
            'original_report_due_at' => 'datetime',
            'current_report_due_at' => 'datetime',
            'first_report_published_at' => 'datetime',
            'replacement_window_ends_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function brief(): BelongsTo
    {
        return $this->belongsTo(Brief::class);
    }

    public function initialBriefVersion(): BelongsTo
    {
        return $this->belongsTo(BriefVersion::class, 'initial_brief_version_id');
    }

    public function currentBriefVersion(): BelongsTo
    {
        return $this->belongsTo(BriefVersion::class, 'current_brief_version_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function components(): HasMany
    {
        return $this->hasMany(OrderComponent::class)->orderBy('sort_order')->orderBy('id');
    }

    public function changes(): HasMany
    {
        return $this->hasMany(OrderChange::class)->latest('proposed_at');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest('id');
    }

    public function allocatedPayment(): ?Payment
    {
        return $this->payments()->whereNotNull('allocated_at')->first();
    }

    public function orderAreas(): HasMany
    {
        return $this->hasMany(OrderArea::class)->orderBy('recommendation_round')->orderBy('id');
    }

    public function selectedOrderAreas(): HasMany
    {
        return $this->hasMany(OrderArea::class)->where('status', OrderAreaStatus::Selected->value);
    }

    public function orderProperties(): HasMany
    {
        return $this->hasMany(OrderProperty::class)->orderBy('id');
    }

    public function partnerOffers(): HasMany
    {
        return $this->hasMany(PartnerOffer::class)->orderBy('sequence_number')->orderBy('id');
    }

    public function partnerAssignments(): HasMany
    {
        return $this->hasMany(PartnerAssignment::class)->orderByDesc('started_at')->orderByDesc('id');
    }

    public function activeAssignment(): ?PartnerAssignment
    {
        return $this->partnerAssignments()
            ->where('status', PartnerAssignmentStatus::Active->value)
            ->first();
    }

    public function analyses(): HasMany
    {
        return $this->hasMany(Analysis::class)->orderByDesc('version');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class)->orderByDesc('version');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function privateFiles(): HasMany
    {
        return $this->hasMany(PrivateFile::class)->orderByDesc('created_at');
    }

    public function consultation(): HasOne
    {
        return $this->hasOne(Consultation::class);
    }

    public function supportRequests(): HasMany
    {
        return $this->hasMany(SupportRequest::class)->orderByDesc('created_at');
    }

    public function replacementSearch(): HasOne
    {
        return $this->hasOne(ReplacementSearch::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class)->orderByDesc('created_at');
    }

    public function bumpAnalysisInputRevision(): void
    {
        $this->increment('analysis_input_revision');
    }

    public function scopeConsumingCapacity(Builder $query): Builder
    {
        return $query->whereIn('status', OrderStatus::capacityStatusValues());
    }

    public function hasPropertySearchStarted(): bool
    {
        return $this->components()
            ->where('code', 'property_search')
            ->whereHas('workEvents', fn (Builder $q): Builder => $q->where('event_type', 'started'))
            ->exists();
    }
}
