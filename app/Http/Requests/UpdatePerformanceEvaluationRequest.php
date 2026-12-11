<?php

namespace App\Http\Requests;

use App\Models\PerformanceEvaluation;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePerformanceEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $evaluation = $this->route('evaluation');

        return $evaluation instanceof PerformanceEvaluation
            && ($this->user()?->can('update', $evaluation) ?? false);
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
