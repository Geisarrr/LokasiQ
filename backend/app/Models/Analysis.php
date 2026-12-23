<?php

namespace App\Models;

use App\Enums\AnalysisStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'order_id',
    'assignment_id',
    'brief_version_id',
    'version',
    'input_revision',
    'status',
    'method_version',
    'primary_radius_meters',
    'partner_rationale',
    'assumptions_notes',
    'needs_fix_notes',
    'reviewed_by',
    'reviewed_at',
    'input_digest',
])]
class Analysis extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'input_revision' => 'integer',
            'status' => AnalysisStatus::class,
            'primary_radius_meters' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(PartnerAssignment::class, 'assignment_id');
    }

    public function briefVersion(): BelongsTo
    {
        return $this->belongsTo(BriefVersion::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(AnalysisCriterion::class)->orderBy('sort_order')->orderBy('id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(CandidateAssessment::class)->orderByDesc('total_score')->orderBy('id');
    }

    public function report(): HasOne
    {
        return $this->hasOne(Report::class);
    }
}
