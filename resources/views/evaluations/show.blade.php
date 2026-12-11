<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Evaluasi &amp; Pelaporan &middot; Detail</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Detail Evaluasi Kinerja') }} &mdash; {{ $evaluation->period }}
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @can('update', $evaluation)
                    <a href="{{ route('evaluations.edit', $evaluation) }}" class="btn-accent-gold">
                        Revisi Pengajuan
                    </a>
                @endcan

                @can('delete', $evaluation)
                    <form action="{{ route('evaluations.destroy', $evaluation) }}" method="POST" class="inline"
                          onsubmit="return confirm('Yakin ingin menghapus (soft delete) data evaluasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-rose-600 hover:text-white transition">
                            Hapus
                        </button>
                    </form>
                @endcan

                <a href="{{ route('evaluations.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6">
        <x-flash-message />

        <!-- Hero Card -->
        <div class="relative overflow-hidden rounded-3xl sidebar-gradient p-6 sm:p-8 text-white shadow-lg shadow-teal-950/15">
            <div class="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full bg-emerald-400/20 blur-2xl"></div>
            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-start sm:items-center gap-5">
                    @if ($evaluation->employee->photo)
                        <img src="{{ Storage::url($evaluation->employee->photo) }}" alt="{{ $evaluation->employee->user->name }}"
                             class="h-20 w-20 rounded-2xl object-cover ring-2 ring-amber-300/80 shadow-lg" />
                    @else
                        <div class="h-20 w-20 rounded-2xl bg-gradient-to-br from-amber-300 to-amber-500 text-[#163d47] flex items-center justify-center font-extrabold text-3xl shadow-lg">
                            {{ strtoupper(substr($evaluation->employee->user->name, 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/15 text-amber-200">
                                Periode {{ $evaluation->period }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-emerald-200">
                                {{ $evaluation->statusLabel() }}
                            </span>
                        </div>
                        <h3 class="mt-2.5 text-2xl font-extrabold">{{ $evaluation->employee->user->name }}</h3>
                        <p class="text-sm text-teal-100/85">
                            <span class="font-mono">{{ $evaluation->employee->nip }}</span>
                            &middot; {{ $evaluation->employee->position->name }}
                            &middot; {{ $evaluation->employee->department->name }}
                        </p>
                        <p class="text-xs text-teal-200/75 mt-1">
                            Tanggal Evaluasi: {{ $evaluation->evaluation_date->format('d F Y') }}
                        </p>
                    </div>
                </div>

                <!-- Score Box -->
                <div class="rounded-2xl bg-white/10 border border-white/15 px-6 py-4 backdrop-blur-sm text-center shrink-0 min-w-[160px]">
                    <div class="text-[11px] font-semibold uppercase tracking-widest text-teal-200/80">Total Skor &amp; Grade</div>
                    @if ($evaluation->total_score !== null)
                        <div class="mt-1 flex items-baseline justify-center gap-2">
                            <span class="text-3xl font-extrabold text-white">{{ number_format((float) $evaluation->total_score, 2) }}</span>
                            <span class="px-2.5 py-0.5 rounded-lg text-sm font-extrabold bg-amber-400 text-[#163d47]">
                                {{ $evaluation->grade }}
                            </span>
                        </div>
                        <div class="text-xs text-emerald-200 mt-1 font-medium">
                            {{ $evaluationService->gradeLabel($evaluation->grade) }}
                        </div>
                    @else
                        <div class="mt-2 text-sm font-semibold text-teal-100/80">Belum Dinilai</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Self Assessment & Evidence -->
        <div class="glass-card p-6 sm:p-8 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900">Penilaian Diri (Self Assessment)</h4>
                    <p class="text-xs text-slate-500">Ringkasan capaian kerja yang diajukan oleh pegawai</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $evaluation->statusBadgeClass() }}">
                    {{ $evaluation->statusLabel() }}
                </span>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50/80 text-sm text-slate-800 leading-relaxed whitespace-pre-line">
                {{ $evaluation->self_assessment }}
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Berkas Bukti Kinerja</div>
                @if ($evaluation->evidence_file)
                    <a href="{{ Storage::url($evaluation->evidence_file) }}" target="_blank" class="btn-primary-teal">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Lihat / Unduh Berkas Bukti
                    </a>
                @else
                    <span class="text-sm text-slate-400">Tidak ada berkas bukti yang dilampirkan.</span>
                @endif
            </div>
        </div>

        <!-- KPI Scores Detail (if evaluated) -->
        @if ($evaluation->criteria->isNotEmpty())
            <div class="glass-card overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100">
                    <h4 class="text-base font-bold text-slate-900">Rincian Penilaian Kriteria KPI</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Skor per indikator beserta bobot persentase</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kriteria KPI</th>
                                <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Bobot</th>
                                <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Skor (1-100)</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Catatan Manajer</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($evaluation->criteria as $criterion)
                                <tr class="table-row-smooth">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900">{{ $criterion->name }}</div>
                                        @if ($criterion->description)
                                            <div class="text-xs text-slate-400 mt-0.5">{{ $criterion->description }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg font-mono text-xs font-bold bg-teal-50 text-teal-800">
                                            {{ $criterion->weight }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center font-mono font-bold text-slate-900">
                                        {{ $criterion->pivot->score }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $criterion->pivot->notes ?: '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50/90 border-t border-slate-200">
                            <tr>
                                <td class="px-6 py-4 font-bold text-slate-900">Total Skor Akhir Berbobot</td>
                                <td class="px-6 py-4 text-center font-mono text-xs font-bold text-slate-600">
                                    {{ $evaluation->criteria->sum('weight') }}%
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-mono text-base font-extrabold text-teal-800">
                                        {{ number_format((float) $evaluation->total_score, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-extrabold {{ $evaluation->gradeBadgeClass() }}">
                                        Grade {{ $evaluation->grade }} ({{ $evaluationService->gradeLabel($evaluation->grade) }})
                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endif

        <!-- Notes Section -->
        @if ($evaluation->manager_notes || $evaluation->hr_notes)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="glass-card p-6">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Catatan Manajer</div>
                    <div class="text-xs text-teal-700 font-semibold mt-1">
                        Penilai: {{ $evaluation->evaluator?->name ?? '-' }}
                    </div>
                    <p class="mt-3 text-sm text-slate-700 leading-relaxed">
                        {{ $evaluation->manager_notes ?: 'Tidak ada catatan.' }}
                    </p>
                </div>

                <div class="glass-card p-6">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Catatan Verifikasi HR</div>
                    <div class="text-xs text-teal-700 font-semibold mt-1">
                        Verifikator: {{ $evaluation->hrVerifier?->name ?? '-' }}
                    </div>
                    <p class="mt-3 text-sm text-slate-700 leading-relaxed">
                        {{ $evaluation->hr_notes ?: 'Belum ada catatan HR.' }}
                    </p>
                </div>
            </div>
        @endif

        <!-- Manager Review Form -->
        @can('review', $evaluation)
            <div id="review-form" class="glass-card p-6 sm:p-8 border-t-4 border-indigo-500"
                 x-data="{ action: '{{ old('action', 'reviewed') }}' }">
                <div class="mb-5">
                    <h4 class="text-base font-bold text-slate-900">Penilaian Manajer Departemen</h4>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Berikan skor 1&ndash;100 untuk setiap kriteria KPI atau kembalikan ke pegawai apabila membutuhkan revisi.
                    </p>
                </div>

                <form action="{{ route('evaluations.review', $evaluation) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 p-4 rounded-2xl border cursor-pointer transition"
                               :class="action === 'reviewed' ? 'border-teal-600 bg-teal-50/60' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="action" value="reviewed" x-model="action"
                                   class="mt-1 text-teal-600 focus:ring-teal-600" />
                            <div>
                                <div class="text-sm font-bold text-slate-900">Beri Skor &amp; Setujui Penilaian</div>
                                <div class="text-xs text-slate-500 mt-0.5">Hitung skor berbobot, tentukan grade, dan teruskan ke HR.</div>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-2xl border cursor-pointer transition"
                               :class="action === 'revision' ? 'border-amber-500 bg-amber-50/70' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="action" value="revision" x-model="action"
                                   class="mt-1 text-amber-600 focus:ring-amber-600" />
                            <div>
                                <div class="text-sm font-bold text-slate-900">Kembalikan untuk Revisi</div>
                                <div class="text-xs text-slate-500 mt-0.5">Minta pegawai memperbaiki pengajuan atau melengkapi bukti.</div>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('action')" />

                    <!-- KPI Criteria Scoring -->
                    <div x-show="action === 'reviewed'" x-transition class="space-y-4">
                        <div class="text-xs font-bold uppercase tracking-wider text-teal-800">
                            Input Skor Kriteria KPI (Skala 1&ndash;100)
                        </div>

                        @if ($criteria->isEmpty())
                            <div class="p-4 rounded-xl bg-rose-50 text-rose-700 text-sm">
                                Belum ada kriteria KPI yang dikonfigurasi oleh HR.
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach ($criteria as $criterion)
                                    @php
                                        $prevScore = $existingScores->get($criterion->id)?->pivot?->score;
                                        $prevNotes = $existingScores->get($criterion->id)?->pivot?->notes;
                                    @endphp
                                    <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70 grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                                        <div class="md:col-span-5">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-sm text-slate-900">{{ $criterion->name }}</span>
                                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold bg-teal-100 text-teal-800">
                                                    Bobot {{ $criterion->weight }}%
                                                </span>
                                            </div>
                                            @if ($criterion->description)
                                                <p class="text-xs text-slate-500 mt-1">{{ $criterion->description }}</p>
                                            @endif
                                        </div>

                                        <div class="md:col-span-3">
                                            <x-input-label :for="'score_' . $criterion->id" value="Skor (1-100)" class="text-xs font-semibold text-slate-700" />
                                            <input id="score_{{ $criterion->id }}"
                                                   name="scores[{{ $criterion->id }}][score]"
                                                   type="number" min="1" max="100"
                                                   value="{{ old("scores.{$criterion->id}.score", $prevScore) }}"
                                                   :required="action === 'reviewed'"
                                                   :disabled="action !== 'reviewed'"
                                                   class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:border-teal-600 focus:ring-teal-600"
                                                   placeholder="1 - 100" />
                                            <x-input-error class="mt-1" :messages="$errors->get('scores.' . $criterion->id . '.score')" />
                                        </div>

                                        <div class="md:col-span-4">
                                            <x-input-label :for="'notes_' . $criterion->id" value="Catatan Kriteria (Opsional)" class="text-xs font-semibold text-slate-700" />
                                            <input id="notes_{{ $criterion->id }}"
                                                   name="scores[{{ $criterion->id }}][notes]"
                                                   type="text"
                                                   value="{{ old("scores.{$criterion->id}.notes", $prevNotes) }}"
                                                   :disabled="action !== 'reviewed'"
                                                   class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:border-teal-600 focus:ring-teal-600"
                                                   placeholder="Komentar singkat..." />
                                            <x-input-error class="mt-1" :messages="$errors->get('scores.' . $criterion->id . '.notes')" />
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <x-input-label for="manager_notes" value="Catatan Manajer" class="font-semibold text-slate-700" />
                        <textarea id="manager_notes" name="manager_notes" rows="3"
                                  :required="action === 'revision'"
                                  class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                                  placeholder="Tuliskan evaluasi menyeluruh atau poin yang perlu direvisi oleh pegawai...">{{ old('manager_notes', $evaluation->manager_notes) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('manager_notes')" />
                    </div>

                    <div class="flex justify-end pt-3 border-t border-slate-100">
                        <button type="submit" class="btn-primary-teal">
                            Simpan Penilaian Manajer
                        </button>
                    </div>
                </form>
            </div>
        @endcan

        <!-- HR Final Verification Form -->
        @can('verify', $evaluation)
            <div id="verify-form" class="glass-card p-6 sm:p-8 border-t-4 border-emerald-500"
                 x-data="{ status: '{{ old('status', 'approved') }}' }">
                <div class="mb-5">
                    <h4 class="text-base font-bold text-slate-900">Verifikasi Akhir HR</h4>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Tinjau hasil penilaian manajer dan berikan keputusan akhir (Disetujui atau Ditolak).
                    </p>
                </div>

                <form action="{{ route('evaluations.verify', $evaluation) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 p-4 rounded-2xl border cursor-pointer transition"
                               :class="status === 'approved' ? 'border-emerald-500 bg-emerald-50/70' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="status" value="approved" x-model="status"
                                   class="mt-1 text-emerald-600 focus:ring-emerald-600" />
                            <div>
                                <div class="text-sm font-bold text-emerald-900">Setujui (Approved)</div>
                                <div class="text-xs text-slate-600 mt-0.5">Sahkan hasil evaluasi kinerja pegawai sebagai laporan resmi.</div>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-2xl border cursor-pointer transition"
                               :class="status === 'rejected' ? 'border-rose-500 bg-rose-50/70' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="status" value="rejected" x-model="status"
                                   class="mt-1 text-rose-600 focus:ring-rose-600" />
                            <div>
                                <div class="text-sm font-bold text-rose-900">Tolak (Rejected)</div>
                                <div class="text-xs text-slate-600 mt-0.5">Tolak hasil evaluasi disertai catatan alasan penolakan HR.</div>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('status')" />

                    <div>
                        <x-input-label for="hr_notes" value="Catatan Verifikasi HR" class="font-semibold text-slate-700" />
                        <textarea id="hr_notes" name="hr_notes" rows="3"
                                  :required="status === 'rejected'"
                                  class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                                  placeholder="Tuliskan catatan persetujuan atau alasan penolakan...">{{ old('hr_notes', $evaluation->hr_notes) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('hr_notes')" />
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                        <button type="submit" class="btn-primary-teal">
                            Simpan Verifikasi Akhir HR
                        </button>
                    </div>
                </form>
            </div>
        @endcan
    </div>
</x-app-layout>
