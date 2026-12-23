<?php

namespace App\Http\Requests\Admin;

use App\Enums\PackageStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePackageRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'string', Rule::in(array_column(PackageStatus::cases(), 'value'))],
            'terms_text' => ['nullable', 'string', 'max:5000'],
            'components' => ['required', 'array', 'min:1'],
            'components.*.code' => ['required', 'string', 'max:64'],
            'components.*.name' => ['required', 'string', 'max:120'],
            'components.*.description' => ['nullable', 'string', 'max:500'],
            'components.*.price_idr' => ['required', 'integer', 'min:0'],
            'components.*.sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama paket wajib diisi.',
            'status.in' => 'Status paket tidak valid.',
            'components.required' => 'Rincian komponen paket wajib diisi.',
            'components.*.price_idr.min' => 'Nominal komponen tidak boleh negatif.',
        ];
    }
}
