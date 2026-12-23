<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class SelectOrderAreasRequest extends FormRequest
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
        $maxAreas = (int) config('lokasiq.max_selected_areas', 3);

        return [
            'order_area_ids' => ['required', 'array', 'min:1', "max:{$maxAreas}"],
            'order_area_ids.*' => ['required', 'integer', 'distinct'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $maxAreas = (int) config('lokasiq.max_selected_areas', 3);

        return [
            'order_area_ids.required' => 'Pilih minimal satu area rekomendasi.',
            'order_area_ids.max' => "Anda dapat memilih maksimal {$maxAreas} area per pesanan.",
        ];
    }
}
