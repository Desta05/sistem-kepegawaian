<?php

namespace Tests\Feature;

use App\Models\EvaluationCriterion;
use App\Models\PerformanceEvaluation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerformanceEvaluationModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_crud_evaluation_criteria_and_non_hr_is_forbidden(): void
    {
        $this->seed();

        $hr = User::where('email', 'hr@kantor.com')->firstOrFail();
        $manager = User::where('email', 'manajer@kantor.com')->firstOrFail();
        $employee = User::where('email', 'pegawai@kantor.com')->firstOrFail();

        foreach ([$manager, $employee] as $user) {
            $this->actingAs($user)->get(route('evaluation-criteria.index'))->assertForbidden();
            $this->actingAs($user)->post(route('evaluation-criteria.store'), [
                'name' => 'Inisiatif',
                'weight' => 10,
            ])->assertForbidden();
        }

        $this->actingAs($hr)->get(route('evaluation-criteria.index'))
            ->assertOk()
            ->assertSee('Kedisiplinan')
            ->assertSee('Kualitas Kerja')
            ->assertSee('Kerjasama');

        $this->actingAs($hr)->post(route('evaluation-criteria.store'), [
            'name' => 'Inovasi',
            'weight' => 15,
            'description' => 'Inisiatif perbaikan proses kerja.',
        ])->assertRedirect(route('evaluation-criteria.index'));

        $criterion = EvaluationCriterion::where('name', 'Inovasi')->firstOrFail();

        $this->actingAs($hr)->put(route('evaluation-criteria.update', $criterion), [
            'name' => 'Inovasi & Inisiatif',
            'weight' => 20,
            'description' => 'Diperbarui.',
        ])->assertRedirect(route('evaluation-criteria.index'));

        $this->assertDatabaseHas('evaluation_criteria', [
            'id' => $criterion->id,
            'name' => 'Inovasi & Inisiatif',
            'weight' => 20,
        ]);

        // Unused criterion can be deleted
        $this->actingAs($hr)->delete(route('evaluation-criteria.destroy', $criterion))
            ->assertRedirect(route('evaluation-criteria.index'));
        $this->assertDatabaseMissing('evaluation_criteria', ['id' => $criterion->id]);

        // Used criterion cannot be deleted
        $usedCriterion = EvaluationCriterion::where('name', 'Kedisiplinan')->firstOrFail();
        $this->actingAs($hr)->delete(route('evaluation-criteria.destroy', $usedCriterion))
            ->assertRedirect(route('evaluation-criteria.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('evaluation_criteria', ['id' => $usedCriterion->id]);
    }

    public function test_employee_can_submit_and_revise_own_evaluation_but_cannot_access_others(): void
    {
        $this->seed();
        Storage::fake('public');

        $destaUser = User::where('email', 'pegawai@kantor.com')->firstOrFail();
        $sitiUser = User::where('email', 'siti@kantor.com')->firstOrFail();

        // Submit new evaluation with evidence file
        $response = $this->actingAs($destaUser)->post(route('evaluations.store'), [
            'period' => '2026-Q4-Extra',
            'evaluation_date' => '2026-12-11',
            'self_assessment' => 'Menyelesaikan modul pelaporan dan pengujian integrasi sistem kepegawaian.',
            'evidence_file' => UploadedFile::fake()->create('bukti-kinerja.pdf', 150, 'application/pdf'),
        ]);

        $createdEval = PerformanceEvaluation::where('period', '2026-Q4-Extra')->firstOrFail();
        $response->assertRedirect(route('evaluations.show', $createdEval));
        $this->assertSame(PerformanceEvaluation::STATUS_SUBMITTED, $createdEval->status);
        $this->assertNotNull($createdEval->evidence_file);
        Storage::disk('public')->assertExists($createdEval->evidence_file);

        // Cannot view or edit another employee's evaluation via ID manipulation
        $sitiEval = PerformanceEvaluation::where('employee_id', $sitiUser->employee->id)->firstOrFail();
        $this->actingAs($destaUser)->get(route('evaluations.show', $sitiEval))->assertForbidden();
        $this->actingAs($destaUser)->get(route('evaluations.edit', $sitiEval))->assertForbidden();
        $this->actingAs($destaUser)->put(route('evaluations.update', $sitiEval), [
            'period' => 'Hacked',
            'evaluation_date' => '2026-12-11',
            'self_assessment' => 'Unauthorized edit attempt.',
        ])->assertForbidden();

        // Cannot edit own evaluation if status is NOT revision
        $this->actingAs($destaUser)->get(route('evaluations.edit', $createdEval))->assertForbidden();

        // Can edit own evaluation when status IS revision
        $revisionEval = PerformanceEvaluation::where('employee_id', $destaUser->employee->id)
            ->where('status', PerformanceEvaluation::STATUS_REVISION)
            ->firstOrFail();

        $this->actingAs($destaUser)->get(route('evaluations.edit', $revisionEval))->assertOk();
        $this->actingAs($destaUser)->put(route('evaluations.update', $revisionEval), [
            'period' => '2026-Q2',
            'evaluation_date' => '2026-06-26',
            'self_assessment' => 'Sudah ditambahkan rincian metrik query sebelum dan sesudah optimasi beserta bukti laporan.',
            'evidence_file' => UploadedFile::fake()->create('revisi-bukti.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('evaluations.show', $revisionEval));

        $revisionEval->refresh();
        $this->assertSame(PerformanceEvaluation::STATUS_SUBMITTED, $revisionEval->status);
        Storage::disk('public')->assertExists($revisionEval->evidence_file);
    }

    public function test_manager_can_only_view_and_score_same_department_evaluations(): void
    {
        $this->seed();

        $manager = User::where('email', 'manajer@kantor.com')->firstOrFail(); // IT Dept
        $destaUser = User::where('email', 'pegawai@kantor.com')->firstOrFail(); // IT Dept
        $sitiUser = User::where('email', 'siti@kantor.com')->firstOrFail(); // FIN Dept

        $destaSubmitted = PerformanceEvaluation::where('employee_id', $destaUser->employee->id)
            ->where('status', PerformanceEvaluation::STATUS_SUBMITTED)
            ->firstOrFail();

        $sitiEval = PerformanceEvaluation::where('employee_id', $sitiUser->employee->id)->firstOrFail();

        // Manager list shows Desta (IT), does not show Siti (FIN)
        $this->actingAs($manager)->get(route('evaluations.index'))
            ->assertOk()
            ->assertSee('Desta Mufrianto')
            ->assertDontSee('Siti Rahmawati');

        // Manager cannot view or score another department's evaluation
        $this->actingAs($manager)->get(route('evaluations.show', $sitiEval))->assertForbidden();
        $this->actingAs($manager)->patch(route('evaluations.review', $sitiEval), [
            'action' => 'revision',
            'manager_notes' => 'Cross department attempt.',
        ])->assertForbidden();

        // Manager scores Desta's submitted evaluation
        $criteria = EvaluationCriterion::orderBy('id')->get();
        $scoresInput = [];
        foreach ($criteria as $criterion) {
            $scoresInput[$criterion->id] = [
                'score' => 88,
                'notes' => 'Sangat baik pada kriteria ' . $criterion->name,
            ];
        }

        $this->actingAs($manager)->patch(route('evaluations.review', $destaSubmitted), [
            'action' => 'reviewed',
            'manager_notes' => 'Lanjutkan performa terbaik.',
            'scores' => $scoresInput,
        ])->assertRedirect(route('evaluations.show', $destaSubmitted));

        $destaSubmitted->refresh();
        $this->assertSame(PerformanceEvaluation::STATUS_REVIEWED, $destaSubmitted->status);
        $this->assertSame('88.00', (string) $destaSubmitted->total_score);
        $this->assertSame('A', $destaSubmitted->grade);
        $this->assertSame($manager->id, $destaSubmitted->evaluator_id);
        $this->assertCount($criteria->count(), $destaSubmitted->criteria);
    }

    public function test_hr_can_verify_soft_delete_and_restore_evaluations(): void
    {
        $this->seed();

        $hr = User::where('email', 'hr@kantor.com')->firstOrFail();
        $reviewedEval = PerformanceEvaluation::where('status', PerformanceEvaluation::STATUS_REVIEWED)->firstOrFail();

        // Verify HR approval
        $this->actingAs($hr)->patch(route('evaluations.verify', $reviewedEval), [
            'status' => 'approved',
            'hr_notes' => 'Disetujui oleh HR setelah tinjauan berkala.',
        ])->assertRedirect(route('evaluations.show', $reviewedEval));

        $reviewedEval->refresh();
        $this->assertSame(PerformanceEvaluation::STATUS_APPROVED, $reviewedEval->status);
        $this->assertSame($hr->id, $reviewedEval->hr_verifier_id);

        // Soft delete
        $this->actingAs($hr)->delete(route('evaluations.destroy', $reviewedEval))
            ->assertRedirect(route('evaluations.index'));
        $this->assertSoftDeleted('performance_evaluations', ['id' => $reviewedEval->id]);

        // Restore
        $this->actingAs($hr)->post(route('evaluations.restore', $reviewedEval->id))
            ->assertRedirect(route('evaluations.index', ['trashed' => 1]));
        $this->assertNotSoftDeleted('performance_evaluations', ['id' => $reviewedEval->id]);
    }

    public function test_report_filtering_and_pdf_export_work_for_hr_and_manager(): void
    {
        $this->seed();

        $hr = User::where('email', 'hr@kantor.com')->firstOrFail();
        $manager = User::where('email', 'manajer@kantor.com')->firstOrFail();
        $employee = User::where('email', 'pegawai@kantor.com')->firstOrFail();

        // Employee forbidden from report and PDF
        $this->actingAs($employee)->get(route('evaluations.report'))->assertForbidden();
        $this->actingAs($employee)->get(route('evaluations.report.pdf'))->assertForbidden();

        // HR report with filters
        $this->actingAs($hr)->get(route('evaluations.report', [
            'start_date' => '2026-09-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
        ]))->assertOk()
            ->assertSee('Desta Mufrianto')
            ->assertDontSee('Andi Wijaya');

        // Manager report scoped to IT dept only
        $this->actingAs($manager)->get(route('evaluations.report'))
            ->assertOk()
            ->assertSee('Desta Mufrianto')
            ->assertDontSee('Siti Rahmawati');

        // PDF Export returns PDF response
        $pdfResponse = $this->actingAs($hr)->get(route('evaluations.report.pdf', [
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
        ]));

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
    }
}
