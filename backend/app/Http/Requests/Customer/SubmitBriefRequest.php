<?php

namespace App\Http\Requests\Customer;

use App\Enums\CoffeeConcept;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitBriefRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:120'],
            'concept' => ['required', 'string', Rule::in(CoffeeConcept::values())],
            'cities' => ['required', 'array', 'min:1'],
            'cities.*' => ['string', Rule::in(config('lokasiq.jabodetabek_cities', []))],
            'annual_rent_budget_idr' => ['required', 'integer', 'min:1000000'],
            'min_size_sqm' => ['required', 'integer', 'min:5'],
            'target_customers' => ['required', 'string', 'max:500'],
            'mandatory_criteria' => ['required', 'array', 'min:1'],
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
            'title.required' => 'Nama rencana kedai wajib diisi.',
            'concept.required' => 'Konsep usaha wajib dipilih (takeaway atau dine_in).',
            'concept.in' => 'Konsep usaha hanya boleh takeaway atau dine_in.',
            'cities.required' => 'Pilih minimal satu wilayah di Jabodetabek.',
            'cities.*.in' => 'Wilayah yang dipilih harus berada dalam cakupan Jabodetabek.',
            'annual_rent_budget_idr.required' => 'Anggaran sewa tahunan wajib diisi.',
            'min_size_sqm.required' => 'Kebutuhan luas minimum wajib diisi.',
            'target_customers.required' => 'Target pelanggan wajib diisi.',
            'mandatory_criteria.required' => 'Minimal satu kriteria wajib harus diisi.',
        ];
    }
}
