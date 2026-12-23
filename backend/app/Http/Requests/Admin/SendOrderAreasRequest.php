<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SendOrderAreasRequest extends FormRequest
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
            'order_area_ids' => ['required', 'array', 'min:1'],
            'order_area_ids.*' => ['required', 'integer', 'distinct'],
            'snapshot_overrides' => ['nullable', 'array'],
        ];
    }
}
