<?php

namespace App\Http\Requests\Partner;

use App\Enums\ReportType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublishReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPartner() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'report_type' => ['nullable', 'string', Rule::enum(ReportType::class)],
            'revision_reason' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
