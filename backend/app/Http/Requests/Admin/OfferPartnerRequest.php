<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OfferPartnerRequest extends FormRequest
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
            'partner_id' => ['required', 'integer', 'exists:users,id'],
            'ttl_hours' => ['nullable', 'integer', 'min:1', 'max:72'],
        ];
    }
}
