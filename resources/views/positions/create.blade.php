<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Master Data &middot; Jabatan</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Tambah Jabatan') }}
                </h2>
            </div>
            <a href="{{ route('positions.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-6 sm:p-8">
            <form action="{{ route('positions.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama Jabatan" class="font-semibold text-slate-700" />
                    <x-text-input id="name" name="name" type="text"
                                  class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                  :value="old('name')" placeholder="Contoh: Software Engineer" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('positions.index') }}"
                       class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary-teal">Simpan Jabatan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
