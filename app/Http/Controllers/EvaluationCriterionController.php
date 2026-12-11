<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEvaluationCriterionRequest;
use App\Http\Requests\UpdateEvaluationCriterionRequest;
use App\Models\EvaluationCriterion;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EvaluationCriterionController extends Controller
{
    public function index(): View
    {
        $criteria = EvaluationCriterion::withCount('evaluationScores')
            ->orderBy('id')
            ->paginate(10);

        $totalWeight = (int) EvaluationCriterion::sum('weight');

        return view('evaluation-criteria.index', compact('criteria', 'totalWeight'));
    }

    public function create(): View
    {
        return view('evaluation-criteria.create');
    }

    public function store(StoreEvaluationCriterionRequest $request): RedirectResponse
    {
        EvaluationCriterion::create($request->validated());

        return redirect()
            ->route('evaluation-criteria.index')
            ->with('success', 'Kriteria penilaian KPI berhasil ditambahkan.');
    }

    public function edit(EvaluationCriterion $evaluationCriterion): View
    {
        return view('evaluation-criteria.edit', ['criterion' => $evaluationCriterion]);
    }

    public function update(
        UpdateEvaluationCriterionRequest $request,
        EvaluationCriterion $evaluationCriterion
    ): RedirectResponse {
        $evaluationCriterion->update($request->validated());

        return redirect()
            ->route('evaluation-criteria.index')
            ->with('success', 'Kriteria penilaian KPI berhasil diperbarui.');
    }

    public function destroy(EvaluationCriterion $evaluationCriterion): RedirectResponse
    {
        if ($evaluationCriterion->evaluationScores()->exists()) {
            return redirect()
                ->route('evaluation-criteria.index')
                ->with('error', 'Kriteria tidak dapat dihapus karena sudah digunakan pada data evaluasi.');
        }

        $evaluationCriterion->delete();

        return redirect()
            ->route('evaluation-criteria.index')
            ->with('success', 'Kriteria penilaian KPI berhasil dihapus.');
    }
}
