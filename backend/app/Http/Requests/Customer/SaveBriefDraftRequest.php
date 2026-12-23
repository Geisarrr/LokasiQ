<?php

namespace App\Http\Requests\Customer;

use App\Enums\CoffeeConcept;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveBriefDraftRequest extends FormRequest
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
            'title' => ['nullable', 'string', 'max:120'],
            'concept' => ['nullable', 'string', Rule::in(CoffeeConcept::values())],
            'cities' => ['nullable', 'array'],
            'cities.*' => ['string', Rule::in(config('lokasiq.jabodetabek_cities', []))],
            'annual_rent_budget_idr' => ['nullable', 'integer', 'min:0'],
            'min_size_sqm' => ['nullable', 'integer', 'min:0'],
            'target_customers' => ['nullable', 'string', 'max:500'],
            'mandatory_criteria' => ['nullable', 'array'],
            'mandatory_criteria.*' => ['string', 'max:200'],
            'optional_preferences' => ['nullable', 'array'],
            'optional_preferences.*' => ['string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'concept.in' => 'Konsep usaha hanya boleh takeaway atau dine_in.',
            'cities.*.in' => 'Wilayah harus berada dalam cakupan Jabodetabek.',
        ];
    }
}
