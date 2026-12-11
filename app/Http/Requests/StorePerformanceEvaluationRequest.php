<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePerformanceEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->isEmployee() ?? false) && $this->user()?->employee !== null;
    }

    public function rules(): array
    {
        return [
            'period' => ['required', 'string', 'max:50'],
            'evaluation_date' => ['required', 'date'],
            'self_assessment' => ['required', 'string', 'min:10', 'max:5000'],
            'evidence_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ];
    }
}
