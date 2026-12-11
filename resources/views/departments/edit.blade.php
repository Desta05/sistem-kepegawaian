<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Master Data &middot; Departemen</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Edit Departemen') }}
                </h2>
            </div>
            <a href="{{ route('departments.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-6 sm:p-8">
            <form action="{{ route('departments.update', $department) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="code" value="Kode Departemen" class="font-semibold text-slate-700" />
                    <x-text-input id="code" name="code" type="text"
                                  class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                  :value="old('code', $department->code)" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('code')" />
                </div>

                <div>
                    <x-input-label for="name" value="Nama Departemen" class="font-semibold text-slate-700" />
                    <x-text-input id="name" name="name" type="text"
                                  class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                  :value="old('name', $department->name)" required />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('departments.index') }}"
                       class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary-teal">Perbarui Departemen</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
