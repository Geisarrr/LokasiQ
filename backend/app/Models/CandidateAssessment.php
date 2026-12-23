<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'analysis_id',
    'order_property_id',
    'verification_id',
    'mandatory_pass',
    'total_score',
    'indicator_snapshot',
    'tradeoff_summary',
])]
class CandidateAssessment extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mandatory_pass' => 'boolean',
            'total_score' => 'float',
            'indicator_snapshot' => 'array',
        ];
    }

    public function analysis(): BelongsTo
    {
        return $this->belongsTo(Analysis::class);
    }

    public function orderProperty(): BelongsTo
    {
        return $this->belongsTo(OrderProperty::class);
    }

    public function verification(): BelongsTo
    {
        return $this->belongsTo(PropertyVerification::class, 'verification_id');
    }

    public function reportProperty(): HasOne
    {
        return $this->hasOne(ReportProperty::class);
    }
}
