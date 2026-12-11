<?php

namespace App\Http\Requests;

use App\Models\PerformanceEvaluation;
use Illuminate\Foundation\Http\FormRequest;

class VerifyPerformanceEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $evaluation = $this->route('evaluation');

        return $evaluation instanceof PerformanceEvaluation
            && ($this->user()?->can('verify', $evaluation) ?? false);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:approved,rejected'],
            'hr_notes' => ['nullable', 'required_if:status,rejected', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'hr_notes.required_if' => 'Catatan HR wajib diisi apabila evaluasi ditolak.',
        ];
    }
}
