<?php

namespace App\Http\Requests\Admin;

use App\Enums\CoordinatePrecision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'canonical_code' => ['nullable', 'string', 'max:80', 'alpha_dash', 'unique:properties,canonical_code'],
            'name' => ['required', 'string', 'max:180'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', Rule::in(config('lokasiq.jabodetabek_cities', []))],
            'unit_reference' => ['nullable', 'string', 'max:80'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'coordinate_precision' => ['nullable', 'string', Rule::enum(CoordinatePrecision::class)],
            'metadata' => ['nullable', 'array'],
        ];
    }
}
