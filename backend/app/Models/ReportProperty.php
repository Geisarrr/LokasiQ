<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'report_id',
    'candidate_assessment_id',
    'property_id',
    'display_order',
    'rank_position',
    'total_score',
    'is_fulfillment_candidate',
    'property_snapshot',
])]
class ReportProperty extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'rank_position' => 'integer',
            'total_score' => 'float',
            'is_fulfillment_candidate' => 'boolean',
            'property_snapshot' => 'array',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(CandidateAssessment::class, 'candidate_assessment_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
