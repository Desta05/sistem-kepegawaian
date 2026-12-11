<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Personal &middot; Profil Saya</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Perbarui Data Pribadi') }}
                </h2>
            </div>
            <a href="{{ route('my-profile.show', $employee) }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                &larr; Kembali ke Profil
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="glass-card p-6 sm:p-8">
            <form action="{{ route('my-profile.update', $employee) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="rounded-2xl bg-teal-50/70 border border-teal-100 p-4 text-sm text-slate-600">
                    <p class="font-bold text-teal-900">{{ $employee->user->name }} ({{ $employee->nip }})</p>
                    <p class="mt-0.5">{{ $employee->position->name }} &middot; {{ $employee->department->name }}</p>
                    <p class="text-xs text-slate-500 mt-1.5">Untuk perubahan NIP, Departemen, atau Jabatan, silakan hubungi tim HR.</p>
                </div>

                <div>
                    <x-input-label for="phone" value="Nomor Telepon" class="font-semibold text-slate-700" />
                    <x-text-input id="phone" name="phone" type="text"
                                  class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                                  :value="old('phone', $employee->phone)" placeholder="08xxxxxxxxxx" />
                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                </div>

                <div>
                    <x-input-label for="address" value="Alamat" class="font-semibold text-slate-700" />
                    <textarea id="address" name="address" rows="3"
                              class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600">{{ old('address', $employee->address) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>

                <div>
                    <x-input-label for="photo" value="Foto Profil (JPG/PNG/WEBP, maks 2MB)" class="font-semibold text-slate-700" />
                    @if ($employee->photo)
                        <div class="my-2">
                            <img src="{{ Storage::url($employee->photo) }}" alt="{{ $employee->user->name }}"
                                 class="h-20 w-20 rounded-2xl object-cover ring-2 ring-teal-100" />
                        </div>
                    @endif
                    <input id="photo" name="photo" type="file" accept="image/*"
                           class="mt-1.5 block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition" />
                    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('my-profile.show', $employee) }}"
                       class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary-teal">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
