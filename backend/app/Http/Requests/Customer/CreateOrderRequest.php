<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'brief_id' => ['required', 'integer', 'exists:briefs,id'],
            'package_id' => ['required', 'integer', 'exists:packages,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'brief_id.required' => 'Brief kebutuhan wajib dipilih.',
            'brief_id.exists' => 'Brief tidak ditemukan.',
            'package_id.required' => 'Paket layanan wajib dipilih.',
            'package_id.exists' => 'Paket layanan tidak ditemukan.',
        ];
    }
}
