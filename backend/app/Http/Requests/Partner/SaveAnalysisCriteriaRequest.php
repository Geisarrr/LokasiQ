<?php

namespace App\Http\Requests\Partner;

use App\Enums\CriterionDirection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAnalysisCriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPartner() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'analysis_id' => ['nullable', 'integer', 'exists:analyses,id'],
            'primary_radius_meters' => ['nullable', 'integer', Rule::in([500, 1000])],
            'partner_rationale' => ['nullable', 'string', 'max:3000'],
            'assumptions_notes' => ['nullable', 'string', 'max:3000'],
            'criteria' => ['required', 'array', 'min:1'],
            'criteria.*.code' => ['required', 'string', 'max:64', 'alpha_dash'],
            'criteria.*.label' => ['required', 'string', 'max:160'],
            'criteria.*.unit' => ['nullable', 'string', 'max:40'],
            'criteria.*.direction' => ['nullable', 'string', Rule::enum(CriterionDirection::class)],
            'criteria.*.weight_percent' => ['required', 'numeric'],
            'criteria.*.normalization_rule' => ['nullable', 'string', 'max:1000'],
            'criteria.*.radius_meters' => ['nullable', 'integer', Rule::in([500, 1000])],
            'criteria.*.data_source_requirement' => ['nullable', 'string', 'max:160'],
            'criteria.*.rationale' => ['required', 'string', 'max:1000'],
            'criteria.*.is_required' => ['nullable', 'boolean'],
        ];
    }
}
