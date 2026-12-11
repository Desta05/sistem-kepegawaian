<?php

namespace App\Http\Requests;

use App\Models\EvaluationCriterion;
use App\Models\PerformanceEvaluation;
use Illuminate\Foundation\Http\FormRequest;

class ReviewPerformanceEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $evaluation = $this->route('evaluation');

        return $evaluation instanceof PerformanceEvaluation
            && ($this->user()?->can('review', $evaluation) ?? false);
    }

    public function rules(): array
    {
        $rules = [
            'action' => ['required', 'in:reviewed,revision'],
            'manager_notes' => ['nullable', 'required_if:action,revision', 'string', 'max:2000'],
        ];

        if ($this->input('action') === 'reviewed') {
            $rules['scores'] = ['required', 'array', 'min:1'];

            foreach (EvaluationCriterion::pluck('id') as $criterionId) {
                $rules["scores.{$criterionId}.score"] = ['required', 'integer', 'min:1', 'max:100'];
                $rules["scores.{$criterionId}.notes"] = ['nullable', 'string', 'max:500'];
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'manager_notes.required_if' => 'Catatan manajer wajib diisi ketika mengembalikan evaluasi untuk revisi.',
            'scores.*.*.required' => 'Skor untuk setiap kriteria KPI wajib diisi.',
            'scores.*.*.integer' => 'Skor KPI harus berupa angka bulat.',
            'scores.*.*.min' => 'Skor KPI minimal 1.',
            'scores.*.*.max' => 'Skor KPI maksimal 100.',
        ];
    }
}
