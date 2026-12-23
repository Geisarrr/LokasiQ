<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAreaRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:areas,code'],
            'name' => ['required', 'string', 'max:160'],
            'city' => ['required', 'string', Rule::in(config('lokasiq.jabodetabek_cities', []))],
            'boundary_geojson' => ['required', 'array'],
            'boundary_geojson.type' => ['required', 'string', Rule::in(['Polygon', 'MultiPolygon'])],
            'boundary_geojson.coordinates' => ['required', 'array', 'min:1'],
            'centroid_lat' => ['required', 'numeric', 'between:-90,90'],
            'centroid_lng' => ['required', 'numeric', 'between:-180,180'],
            'context_snapshot' => ['nullable', 'array'],
            'data_source_name' => ['required', 'string', 'max:160'],
            'data_as_of_date' => ['nullable', 'date'],
            'limitations_note' => ['nullable', 'string', 'max:2000'],
            'curation_rationale' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
