<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\EvaluationCriterion;
use App\Models\PerformanceEvaluation;
use App\Models\User;
use App\Services\EvaluationService;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(EvaluationService::class);

        $kedisiplinan = EvaluationCriterion::create([
            'name' => 'Kedisiplinan',
            'weight' => 30,
            'description' => 'Ketepatan waktu kehadiran, kepatuhan terhadap aturan kerja, dan penyelesaian tugas sesuai jadwal.',
        ]);

        $kualitasKerja = EvaluationCriterion::create([
            'name' => 'Kualitas Kerja',
            'weight' => 40,
            'description' => 'Ketelitian, efektivitas penyelesaian masalah, serta standar mutu hasil pekerjaan.',
        ]);

        $kerjasama = EvaluationCriterion::create([
            'name' => 'Kerjasama',
            'weight' => 30,
            'description' => 'Komunikasi tim, koordinasi lintas departemen, dan kontribusi kolaboratif.',
        ]);

        $criteria = collect([$kedisiplinan, $kualitasKerja, $kerjasama]);

        $hrUser = User::where('email', 'hr@kantor.com')->first();
        $managerUser = User::where('email', 'manajer@kantor.com')->first();

        $destaEmployee = Employee::whereHas('user', fn ($q) => $q->where('email', 'pegawai@kantor.com'))->first();
        $sitiEmployee = Employee::whereHas('user', fn ($q) => $q->where('email', 'siti@kantor.com'))->first();
        $andiEmployee = Employee::whereHas('user', fn ($q) => $q->where('email', 'andi@kantor.com'))->first();

        // 1. Evaluasi Disetujui HR (Approved) - Desta Mufrianto (2026-Q3)
        if ($destaEmployee) {
            $approvedScore = $service->evaluate($criteria, [
                $kedisiplinan->id => ['score' => 90, 'notes' => 'Hadir tepat waktu dan selalu memenuhi deadline sprint.'],
                $kualitasKerja->id => ['score' => 88, 'notes' => 'Kode bersih, terdokumentasi baik, dan minim bug produksi.'],
                $kerjasama->id => ['score' => 85, 'notes' => 'Aktif membantu tim QA dan frontend selama rilis.'],
            ]);

            $approvedEval = PerformanceEvaluation::create([
                'employee_id' => $destaEmployee->id,
                'evaluator_id' => $managerUser?->id,
                'hr_verifier_id' => $hrUser?->id,
                'period' => '2026-Q3',
                'evaluation_date' => '2026-09-28',
                'self_assessment' => 'Berhasil menyelesaikan modul autentikasi, master departemen, jabatan, dan profil pegawai tepat waktu dengan cakupan pengujian otomatis.',
                'manager_notes' => 'Kinerja sangat baik sepanjang kuartal III. Pertahankan kualitas delivery dan komunikasi tim.',
                'hr_notes' => 'Diverifikasi dan disetujui. Memenuhi syarat apresiasi kinerja kuartal.',
                'total_score' => $approvedScore['total_score'],
                'grade' => $approvedScore['grade'],
                'status' => PerformanceEvaluation::STATUS_APPROVED,
            ]);
            $approvedEval->criteria()->sync($approvedScore['pivot_data']);

            // 2. Evaluasi Perlu Revisi (Revision) - Desta Mufrianto (2026-Q2)
            PerformanceEvaluation::create([
                'employee_id' => $destaEmployee->id,
                'evaluator_id' => $managerUser?->id,
                'hr_verifier_id' => null,
                'period' => '2026-Q2',
                'evaluation_date' => '2026-06-25',
                'self_assessment' => 'Melakukan pemeliharaan server internal dan optimasi query database aplikasi kepegawaian.',
                'manager_notes' => 'Mohon tambahkan rincian metrik sebelum dan sesudah optimasi serta unggah lampiran laporan kinerja.',
                'status' => PerformanceEvaluation::STATUS_REVISION,
            ]);

            // 3. Evaluasi Baru Diajukan (Submitted) - Desta Mufrianto (2026-Q4)
            PerformanceEvaluation::create([
                'employee_id' => $destaEmployee->id,
                'evaluator_id' => null,
                'hr_verifier_id' => null,
                'period' => '2026-Q4',
                'evaluation_date' => '2026-12-10',
                'self_assessment' => 'Menyelesaikan integrasi API pelaporan internal serta pendampingan teknis anggota baru di tim IT.',
                'status' => PerformanceEvaluation::STATUS_SUBMITTED,
            ]);
        }

        // 4. Evaluasi Sudah Dinilai Manajer (Reviewed) - Siti Rahmawati (Departemen FIN)
        if ($sitiEmployee) {
            $reviewedScore = $service->evaluate($criteria, [
                $kedisiplinan->id => ['score' => 82, 'notes' => 'Rekonsiliasi harian selesai sesuai jadwal tutup buku.'],
                $kualitasKerja->id => ['score' => 78, 'notes' => 'Laporan keuangan bulanan rapi, perlu percepatan validasi faktur.'],
                $kerjasama->id => ['score' => 80, 'notes' => 'Koordinasi dengan divisi operasional berjalan lancar.'],
            ]);

            $reviewedEval = PerformanceEvaluation::create([
                'employee_id' => $sitiEmployee->id,
                'evaluator_id' => $managerUser?->id,
                'hr_verifier_id' => null,
                'period' => '2026-Q4',
                'evaluation_date' => '2026-12-05',
                'self_assessment' => 'Menyusun laporan arus kas kuartal IV dan merapikan arsip bukti transaksi departemen keuangan.',
                'manager_notes' => 'Secara keseluruhan baik, siap untuk verifikasi akhir oleh tim HR.',
                'total_score' => $reviewedScore['total_score'],
                'grade' => $reviewedScore['grade'],
                'status' => PerformanceEvaluation::STATUS_REVIEWED,
            ]);
            $reviewedEval->criteria()->sync($reviewedScore['pivot_data']);
        }

        // 5. Evaluasi Ditolak HR (Rejected) - Andi Wijaya (Departemen OPS)
        if ($andiEmployee) {
            $rejectedScore = $service->evaluate($criteria, [
                $kedisiplinan->id => ['score' => 58, 'notes' => 'Beberapa kali terlambat mengirimkan laporan logistik mingguan.'],
                $kualitasKerja->id => ['score' => 60, 'notes' => 'Perlu peningkatan ketelitian dalam pencatatan inventaris.'],
                $kerjasama->id => ['score' => 55, 'notes' => 'Koordinasi serah terima shift perlu diperbaiki.'],
            ]);

            $rejectedEval = PerformanceEvaluation::create([
                'employee_id' => $andiEmployee->id,
                'evaluator_id' => $managerUser?->id,
                'hr_verifier_id' => $hrUser?->id,
                'period' => '2026-Q3',
                'evaluation_date' => '2026-09-30',
                'self_assessment' => 'Mengelola pengiriman harian dan pengecekan stok gudang cabang.',
                'manager_notes' => 'Perlu program pembinaan kedisiplinan dan ketelitian operasional.',
                'hr_notes' => 'Ditolak untuk periode insentif Q3. Dijadwalkan sesi coaching bersama HR dan Manajer Operasional.',
                'total_score' => $rejectedScore['total_score'],
                'grade' => $rejectedScore['grade'],
                'status' => PerformanceEvaluation::STATUS_REJECTED,
            ]);
            $rejectedEval->criteria()->sync($rejectedScore['pivot_data']);
        }
    }
}
