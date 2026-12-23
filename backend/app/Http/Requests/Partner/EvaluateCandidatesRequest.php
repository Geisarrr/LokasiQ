<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;

class EvaluateCandidatesRequest extends FormRequest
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
            'candidates' => ['required', 'array', 'min:1'],
            'candidates.*.order_property_id' => ['required', 'integer', 'exists:order_properties,id'],
            'candidates.*.indicators' => ['required', 'array'],
            'candidates.*.tradeoff_summary' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
