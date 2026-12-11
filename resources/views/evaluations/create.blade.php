<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Evaluasi Kinerja &middot; Pengajuan</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Ajukan Evaluasi Kinerja') }}
                </h2>
            </div>
            <a href="{{ route('evaluations.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        @if ($criteria->isNotEmpty())
            <div class="glass-card p-5 border-l-4 border-teal-500">
                <h3 class="text-sm font-bold text-slate-900 mb-2">Indikator Kriteria KPI yang Dinilai</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach ($criteria as $criterion)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800">{{ $criterion->name }}</span>
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold bg-teal-100 text-teal-800">{{ $criterion->weight }}%</span>
                            </div>
                            @if ($criterion->description)
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $criterion->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="glass-card p-6 sm:p-8">
            <form action="{{ route('evaluations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="period" value="Periode Evaluasi" class="font-semibold text-slate-700" />
                        <x-text-input id="period" name="period" type="text"
                                      class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                      :value="old('period', now()->year . '-Q' . now()->quarter)"
                                      placeholder="Contoh: 2026-Q4" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('period')" />
                    </div>

                    <div>
                        <x-input-label for="evaluation_date" value="Tanggal Pengajuan" class="font-semibold text-slate-700" />
                        <x-text-input id="evaluation_date" name="evaluation_date" type="date"
                                      class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                      :value="old('evaluation_date', now()->format('Y-m-d'))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('evaluation_date')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="self_assessment" value="Penilaian Diri (Self Assessment)" class="font-semibold text-slate-700" />
                    <textarea id="self_assessment" name="self_assessment" rows="6"
                              class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                              placeholder="Uraikan pencapaian kerja, kontribusi utama, kendala yang berhasil diselesaikan, dan target ke depan..."
                              required>{{ old('self_assessment') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('self_assessment')" />
                </div>

                <div>
                    <x-input-label for="evidence_file" value="Berkas Bukti Kinerja (PDF/DOC/DOCX/JPG/PNG, maks 5MB)" class="font-semibold text-slate-700" />
                    <input id="evidence_file" name="evidence_file" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           class="mt-1.5 block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition" />
                    <x-input-error class="mt-2" :messages="$errors->get('evidence_file')" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('evaluations.index') }}"
                       class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary-teal">Kirim Pengajuan Evaluasi</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
