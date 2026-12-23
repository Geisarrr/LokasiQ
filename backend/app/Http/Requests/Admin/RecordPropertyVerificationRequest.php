<?php

namespace App\Http\Requests\Admin;

use App\Enums\VerificationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecordPropertyVerificationRequest extends FormRequest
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
            'property_listing_id' => ['required', 'integer', 'exists:property_listings,id'],
            'status' => ['required', 'string', Rule::enum(VerificationStatus::class)],
            'quoted_rent_idr' => ['nullable', 'integer', 'min:0'],
            'rent_period' => ['nullable', 'string', Rule::in(['monthly', 'quarterly', 'yearly'])],
            'area_sqm' => ['nullable', 'numeric', 'min:1'],
            'mandatory_checks' => ['nullable', 'array'],
            'verification_method' => ['nullable', 'string', 'max:80'],
            'respondent_name' => ['nullable', 'string', 'max:120'],
            'verified_at' => ['nullable', 'date'],
            'limitations_note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
