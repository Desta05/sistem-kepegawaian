<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterEvaluationReportRequest;
use App\Http\Requests\ReviewPerformanceEvaluationRequest;
use App\Http\Requests\StorePerformanceEvaluationRequest;
use App\Http\Requests\UpdatePerformanceEvaluationRequest;
use App\Http\Requests\VerifyPerformanceEvaluationRequest;
use App\Models\Department;
use App\Models\EvaluationCriterion;
use App\Models\PerformanceEvaluation;
use App\Services\EvaluationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class PerformanceEvaluationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', PerformanceEvaluation::class);

        $user = $request->user();
        $status = $request->string('status')->trim()->toString();
        $search = $request->string('search')->trim()->toString();
        $departmentId = $request->integer('department_id');
        $showTrashed = $user->isHr() && $request->boolean('trashed');

        $query = PerformanceEvaluation::query()
            ->with([
                'employee.user',
                'employee.department',
                'employee.position',
                'evaluator',
                'hrVerifier',
            ]);

        if ($showTrashed) {
            $query->onlyTrashed();
        }

        if ($user->isManager()) {
            $managerDeptId = $user->employee?->department_id;
            if ($managerDeptId) {
                $query->whereHas('employee', fn (Builder $q) => $q->where('department_id', $managerDeptId));
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->isEmployee()) {
            $employeeId = $user->employee?->id;
            if ($employeeId) {
                $query->where('employee_id', $employeeId);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $query->when(
            in_array($status, PerformanceEvaluation::STATUSES, true),
            fn (Builder $q) => $q->where('status', $status)
        );

        $query->when($user->isHr() && $departmentId > 0, function (Builder $q) use ($departmentId) {
            $q->whereHas('employee', fn (Builder $emp) => $emp->where('department_id', $departmentId));
        });

        $query->when($search !== '', function (Builder $q) use ($search) {
            $q->where(function (Builder $sub) use ($search) {
                $sub->where('period', 'like', "%{$search}%")
                    ->orWhereHas('employee', function (Builder $emp) use ($search) {
                        $emp->where('nip', 'like', "%{$search}%")
                            ->orWhereHas('user', fn (Builder $usr) => $usr->where('name', 'like', "%{$search}%"));
                    });
            });
        });

        $evaluations = $query->latest('evaluation_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $departments = $user->isHr() ? Department::orderBy('name')->get() : collect();
        $statuses = PerformanceEvaluation::statusLabels();
        $trashedCount = $user->isHr() ? PerformanceEvaluation::onlyTrashed()->count() : 0;

        return view('evaluations.index', compact(
            'evaluations',
            'departments',
            'statuses',
            'status',
            'search',
            'departmentId',
            'showTrashed',
            'trashedCount'
        ));
    }

    public function create(): View
    {
        $this->authorize('create', PerformanceEvaluation::class);

        $criteria = EvaluationCriterion::orderBy('id')->get();

        return view('evaluations.create', compact('criteria'));
    }

    public function store(StorePerformanceEvaluationRequest $request): RedirectResponse
    {
        $this->authorize('create', PerformanceEvaluation::class);

        $validated = $request->validated();
        $evidencePath = null;

        try {
            if ($request->hasFile('evidence_file')) {
                $evidencePath = $request->file('evidence_file')->store('evaluations/evidence', 'public');
            }

            $evaluation = PerformanceEvaluation::create([
                'employee_id' => $request->user()->employee->id,
                'period' => $validated['period'],
                'evaluation_date' => $validated['evaluation_date'],
                'self_assessment' => $validated['self_assessment'],
                'evidence_file' => $evidencePath,
                'status' => PerformanceEvaluation::STATUS_SUBMITTED,
            ]);
        } catch (Throwable $e) {
            if ($evidencePath) {
                Storage::disk('public')->delete($evidencePath);
            }

            throw $e;
        }

        return redirect()
            ->route('evaluations.show', $evaluation)
            ->with('success', 'Pengajuan evaluasi kinerja berhasil dikirim.');
    }

    public function show(PerformanceEvaluation $evaluation, EvaluationService $evaluationService): View
    {
        $this->authorize('view', $evaluation);

        $evaluation->load([
            'employee.user',
            'employee.department',
            'employee.position',
            'evaluator',
            'hrVerifier',
            'criteria',
        ]);

        $criteria = EvaluationCriterion::orderBy('id')->get();
        $existingScores = $evaluation->criteria->keyBy('id');

        return view('evaluations.show', compact('evaluation', 'criteria', 'existingScores', 'evaluationService'));
    }

    public function edit(PerformanceEvaluation $evaluation): View
    {
        $this->authorize('update', $evaluation);

        $evaluation->load(['employee.user', 'employee.department', 'employee.position']);

        return view('evaluations.edit', compact('evaluation'));
    }

    public function update(
        UpdatePerformanceEvaluationRequest $request,
        PerformanceEvaluation $evaluation
    ): RedirectResponse {
        $this->authorize('update', $evaluation);

        $validated = $request->validated();
        $oldEvidence = $evaluation->evidence_file;
        $newEvidencePath = null;

        try {
            if ($request->hasFile('evidence_file')) {
                $newEvidencePath = $request->file('evidence_file')->store('evaluations/evidence', 'public');
            }

            $evaluation->update([
                'period' => $validated['period'],
                'evaluation_date' => $validated['evaluation_date'],
                'self_assessment' => $validated['self_assessment'],
                'evidence_file' => $newEvidencePath ?? $evaluation->evidence_file,
                'total_score' => null,
                'grade' => null,
                'status' => PerformanceEvaluation::STATUS_SUBMITTED,
            ]);
        } catch (Throwable $e) {
            if ($newEvidencePath) {
                Storage::disk('public')->delete($newEvidencePath);
            }

            throw $e;
        }

        if ($newEvidencePath && $oldEvidence) {
            Storage::disk('public')->delete($oldEvidence);
        }

        return redirect()
            ->route('evaluations.show', $evaluation)
            ->with('success', 'Revisi evaluasi kinerja berhasil dikirim ulang.');
    }

    public function review(
        ReviewPerformanceEvaluationRequest $request,
        PerformanceEvaluation $evaluation,
        EvaluationService $evaluationService
    ): RedirectResponse {
        $this->authorize('review', $evaluation);

        $validated = $request->validated();

        DB::transaction(function () use ($request, $evaluation, $validated, $evaluationService) {
            if ($validated['action'] === PerformanceEvaluation::STATUS_REVISION) {
                $evaluation->update([
                    'evaluator_id' => $request->user()->id,
                    'manager_notes' => $validated['manager_notes'],
                    'total_score' => null,
                    'grade' => null,
                    'status' => PerformanceEvaluation::STATUS_REVISION,
                ]);

                return;
            }

            $criteria = EvaluationCriterion::orderBy('id')->get();
            $result = $evaluationService->evaluate($criteria, $validated['scores'] ?? []);

            $evaluation->criteria()->sync($result['pivot_data']);

            $evaluation->update([
                'evaluator_id' => $request->user()->id,
                'manager_notes' => $validated['manager_notes'] ?? null,
                'total_score' => $result['total_score'],
                'grade' => $result['grade'],
                'status' => PerformanceEvaluation::STATUS_REVIEWED,
            ]);
        });

        $message = $validated['action'] === PerformanceEvaluation::STATUS_REVISION
            ? 'Evaluasi dikembalikan ke pegawai untuk direvisi.'
            : 'Penilaian KPI berhasil disimpan dan status berubah menjadi Sudah Dinilai Manajer.';

        return redirect()
            ->route('evaluations.show', $evaluation)
            ->with('success', $message);
    }

    public function verify(
        VerifyPerformanceEvaluationRequest $request,
        PerformanceEvaluation $evaluation
    ): RedirectResponse {
        $this->authorize('verify', $evaluation);

        $validated = $request->validated();

        $evaluation->update([
            'hr_verifier_id' => $request->user()->id,
            'hr_notes' => $validated['hr_notes'] ?? null,
            'status' => $validated['status'],
        ]);

        $statusText = $validated['status'] === PerformanceEvaluation::STATUS_APPROVED
            ? 'disetujui'
            : 'ditolak';

        return redirect()
            ->route('evaluations.show', $evaluation)
            ->with('success', "Verifikasi akhir HR berhasil disimpan: evaluasi {$statusText}.");
    }

    public function destroy(PerformanceEvaluation $evaluation): RedirectResponse
    {
        $this->authorize('delete', $evaluation);

        $evaluation->delete();

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'Data evaluasi berhasil dipindahkan ke arsip terhapus (Soft Delete).');
    }

    public function restore(int $id): RedirectResponse
    {
        $evaluation = PerformanceEvaluation::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $evaluation);

        $evaluation->restore();

        return redirect()
            ->route('evaluations.index', ['trashed' => 1])
            ->with('success', 'Data evaluasi berhasil dipulihkan.');
    }

    public function report(FilterEvaluationReportRequest $request, EvaluationService $evaluationService): View
    {
        $this->authorize('viewReport', PerformanceEvaluation::class);

        $filters = $request->validated();
        $baseQuery = $this->buildReportQuery($request, $filters);

        $summaryCollection = (clone $baseQuery)->get();
        $scored = $summaryCollection->whereNotNull('total_score');

        $summary = [
            'total' => $summaryCollection->count(),
            'approved' => $summaryCollection->where('status', PerformanceEvaluation::STATUS_APPROVED)->count(),
            'reviewed' => $summaryCollection->where('status', PerformanceEvaluation::STATUS_REVIEWED)->count(),
            'average_score' => $scored->isNotEmpty() ? round((float) $scored->avg('total_score'), 2) : null,
        ];

        $evaluations = $baseQuery->latest('evaluation_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $statuses = PerformanceEvaluation::statusLabels();

        return view('evaluations.report', compact(
            'evaluations',
            'statuses',
            'filters',
            'summary',
            'evaluationService'
        ));
    }

    public function exportPdf(FilterEvaluationReportRequest $request, EvaluationService $evaluationService): Response
    {
        $this->authorize('viewReport', PerformanceEvaluation::class);

        $filters = $request->validated();
        $evaluations = $this->buildReportQuery($request, $filters)
            ->latest('evaluation_date')
            ->latest('id')
            ->get();

        $scored = $evaluations->whereNotNull('total_score');
        $summary = [
            'total' => $evaluations->count(),
            'approved' => $evaluations->where('status', PerformanceEvaluation::STATUS_APPROVED)->count(),
            'average_score' => $scored->isNotEmpty() ? round((float) $scored->avg('total_score'), 2) : null,
        ];

        $user = $request->user();
        $departmentName = $user->isManager()
            ? ($user->employee?->department?->name ?? 'Departemen Saya')
            : 'Semua Departemen';

        $pdf = Pdf::loadView('evaluations.report-pdf', [
            'evaluations' => $evaluations,
            'filters' => $filters,
            'summary' => $summary,
            'departmentName' => $departmentName,
            'statuses' => PerformanceEvaluation::statusLabels(),
            'evaluationService' => $evaluationService,
            'printedBy' => $user->name,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-evaluasi-kinerja-' . now()->format('Ymd-His') . '.pdf');
    }

    private function buildReportQuery(FilterEvaluationReportRequest $request, array $filters): Builder
    {
        $user = $request->user();

        $query = PerformanceEvaluation::query()
            ->with([
                'employee.user',
                'employee.department',
                'employee.position',
                'evaluator',
                'hrVerifier',
                'criteria',
            ]);

        if ($user->isManager()) {
            $managerDeptId = $user->employee?->department_id;
            if ($managerDeptId) {
                $query->whereHas('employee', fn (Builder $q) => $q->where('department_id', $managerDeptId));
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if (! empty($filters['start_date'])) {
            $query->whereDate('evaluation_date', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->whereDate('evaluation_date', '<=', $filters['end_date']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query;
    }
}
