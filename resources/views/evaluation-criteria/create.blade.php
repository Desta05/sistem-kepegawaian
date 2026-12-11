<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Master KPI &middot; Kriteria Penilaian</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Tambah Kriteria KPI') }}
                </h2>
            </div>
            <a href="{{ route('evaluation-criteria.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-6 sm:p-8">
            <form action="{{ route('evaluation-criteria.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama Kriteria" class="font-semibold text-slate-700" />
                    <x-text-input id="name" name="name" type="text"
                                  class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                  :value="old('name')" placeholder="Contoh: Kedisiplinan, Kualitas Kerja" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="weight" value="Bobot Persentase (%)" class="font-semibold text-slate-700" />
                    <x-text-input id="weight" name="weight" type="number" min="1" max="100"
                                  class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                  :value="old('weight')" placeholder="Contoh: 30" required />
                    <x-input-error class="mt-2" :messages="$errors->get('weight')" />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi Kriteria (Opsional)" class="font-semibold text-slate-700" />
                    <textarea id="description" name="description" rows="4"
                              class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                              placeholder="Jelaskan indikator penilaian untuk kriteria ini...">{{ old('description') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('evaluation-criteria.index') }}"
                       class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary-teal">Simpan Kriteria</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
