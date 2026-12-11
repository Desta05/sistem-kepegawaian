<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Evaluasi Kinerja &middot; Revisi</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Revisi Pengajuan Evaluasi') }}
                </h2>
            </div>
            <a href="{{ route('evaluations.show', $evaluation) }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        @if ($evaluation->manager_notes)
            <div class="rounded-2xl bg-amber-50 border border-amber-200 p-5 text-sm text-amber-900">
                <div class="font-bold text-amber-800 uppercase tracking-wider text-xs mb-1">Catatan Revisi dari Manajer</div>
                <p class="leading-relaxed">{{ $evaluation->manager_notes }}</p>
            </div>
        @endif

        <div class="glass-card p-6 sm:p-8">
            <form action="{{ route('evaluations.update', $evaluation) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="period" value="Periode Evaluasi" class="font-semibold text-slate-700" />
                        <x-text-input id="period" name="period" type="text"
                                      class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                      :value="old('period', $evaluation->period)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('period')" />
                    </div>

                    <div>
                        <x-input-label for="evaluation_date" value="Tanggal Pengajuan" class="font-semibold text-slate-700" />
                        <x-text-input id="evaluation_date" name="evaluation_date" type="date"
                                      class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                      :value="old('evaluation_date', $evaluation->evaluation_date->format('Y-m-d'))" required />
                        <x-input-error class="mt-2" :messages="$errors->get('evaluation_date')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="self_assessment" value="Penilaian Diri (Self Assessment)" class="font-semibold text-slate-700" />
                    <textarea id="self_assessment" name="self_assessment" rows="6"
                              class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                              required>{{ old('self_assessment', $evaluation->self_assessment) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('self_assessment')" />
                </div>

                <div>
                    <x-input-label for="evidence_file" value="Unggah Ulang Berkas Bukti Kinerja (Opsional, maks 5MB)" class="font-semibold text-slate-700" />
                    @if ($evaluation->evidence_file)
                        <p class="mt-1 text-xs text-slate-500">
                            Berkas saat ini:
                            <a href="{{ Storage::url($evaluation->evidence_file) }}" target="_blank" class="font-semibold text-teal-700 underline">
                                Lihat Berkas Saat Ini
                            </a>
                        </p>
                    @endif
                    <input id="evidence_file" name="evidence_file" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition" />
                    <x-input-error class="mt-2" :messages="$errors->get('evidence_file')" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('evaluations.show', $evaluation) }}"
                       class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary-teal">Kirim Ulang Revisi</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
