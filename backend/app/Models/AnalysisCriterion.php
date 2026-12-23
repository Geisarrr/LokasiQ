<?php

namespace App\Models;

use App\Enums\CriterionDirection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'analysis_id',
    'code',
    'label',
    'unit',
    'direction',
    'weight_percent',
    'normalization_rule',
    'radius_meters',
    'data_source_requirement',
    'rationale',
    'is_required',
    'sort_order',
])]
class AnalysisCriterion extends Model
{
    protected $table = 'analysis_criteria';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'direction' => CriterionDirection::class,
            'weight_percent' => 'float',
            'radius_meters' => 'integer',
            'is_required' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function analysis(): BelongsTo
    {
        return $this->belongsTo(Analysis::class);
    }
}
