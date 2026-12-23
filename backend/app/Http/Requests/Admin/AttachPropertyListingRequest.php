<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttachPropertyListingRequest extends FormRequest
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
            'data_source_id' => ['required', 'integer', 'exists:data_sources,id'],
            'external_reference' => ['nullable', 'string', 'max:160'],
            'source_url' => ['nullable', 'url', 'max:500'],
            'contact_name' => ['nullable', 'string', 'max:120'],
            'contact_channel' => ['nullable', 'string', 'max:40'],
            'contact_value' => ['nullable', 'string', 'max:160'],
            'contact_share_allowed' => ['nullable', 'boolean'],
            'contact_permission_source' => ['nullable', 'string', 'max:160'],
            'stated_price_idr' => ['nullable', 'integer', 'min:0'],
            'rent_period' => ['nullable', 'string', Rule::in(['monthly', 'quarterly', 'yearly'])],
            'stated_area_sqm' => ['nullable', 'numeric', 'min:1'],
            'stated_details' => ['nullable', 'array'],
        ];
    }
}
