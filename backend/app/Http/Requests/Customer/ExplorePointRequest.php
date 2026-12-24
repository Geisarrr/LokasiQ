<?php

namespace App\Http\Requests\Customer;

use App\Enums\CoffeeConcept;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExplorePointRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'concept' => ['sometimes', 'string', Rule::in(CoffeeConcept::values())],
            'max_alternatives' => ['sometimes', 'integer', 'between:0,5'],
            'alternative_radius_m' => ['sometimes', 'integer', 'between:500,5000'],
        ];
    }
}
