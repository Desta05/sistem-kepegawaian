<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Manajemen HR &middot; Pegawai</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Tambah Pegawai') }}
                </h2>
            </div>
            <a href="{{ route('employees.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="glass-card p-6 sm:p-8">
            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                @csrf

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-teal-800 border-b border-slate-100 pb-2.5 mb-4">
                        Informasi Akun Login
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="name" value="Nama Lengkap" class="font-semibold text-slate-700" />
                            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600" :value="old('name')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="email" value="Email" class="font-semibold text-slate-700" />
                            <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600" :value="old('email')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div>
                            <x-input-label for="role" value="Role Akses" class="font-semibold text-slate-700" />
                            <select id="role" name="role" class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600" required>
                                <option value="employee" @selected(old('role', 'employee') === 'employee')>Pegawai (Employee)</option>
                                <option value="manager" @selected(old('role') === 'manager')>Manajer (Manager)</option>
                                <option value="hr" @selected(old('role') === 'hr')>HR</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('role')" />
                        </div>

                        <div></div>

                        <div>
                            <x-input-label for="password" value="Password" class="font-semibold text-slate-700" />
                            <x-text-input id="password" name="password" type="password" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600" required />
                            <x-input-error class="mt-2" :messages="$errors->get('password')" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" value="Konfirmasi Password" class="font-semibold text-slate-700" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600" required />
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-teal-800 border-b border-slate-100 pb-2.5 mb-4">
                        Data Kepegawaian
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="nip" value="NIP" class="font-semibold text-slate-700" />
                            <x-text-input id="nip" name="nip" type="text" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600" :value="old('nip')" placeholder="Contoh: EMP-2026-001" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nip')" />
                        </div>

                        <div>
                            <x-input-label for="join_date" value="Tanggal Masuk" class="font-semibold text-slate-700" />
                            <x-text-input id="join_date" name="join_date" type="date" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600" :value="old('join_date')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('join_date')" />
                        </div>

                        <div>
                            <x-input-label for="department_id" value="Departemen" class="font-semibold text-slate-700" />
                            <select id="department_id" name="department_id" class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600" required>
                                <option value="">-- Pilih Departemen --</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>
                                        {{ $department->code }} - {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('department_id')" />
                        </div>

                        <div>
                            <x-input-label for="position_id" value="Jabatan" class="font-semibold text-slate-700" />
                            <select id="position_id" name="position_id" class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600" required>
                                <option value="">-- Pilih Jabatan --</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}" @selected(old('position_id') == $position->id)>
                                        {{ $position->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('position_id')" />
                        </div>

                        <div>
                            <x-input-label for="phone" value="Nomor Telepon" class="font-semibold text-slate-700" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600" :value="old('phone')" placeholder="08xxxxxxxxxx" />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="address" value="Alamat" class="font-semibold text-slate-700" />
                            <textarea id="address" name="address" rows="3"
                                      class="mt-1.5 block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-600 focus:ring-teal-600">{{ old('address') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('address')" />
                        </div>

                        <div>
                            <x-input-label for="photo" value="Foto Profil (JPG/PNG/WEBP, maks 2MB)" class="font-semibold text-slate-700" />
                            <input id="photo" name="photo" type="file" accept="image/*"
                                   class="mt-1.5 block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition" />
                            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                        </div>

                        <div>
                            <x-input-label for="sk_file" value="File SK (PDF/DOC/DOCX, maks 5MB)" class="font-semibold text-slate-700" />
                            <input id="sk_file" name="sk_file" type="file" accept=".pdf,.doc,.docx"
                                   class="mt-1.5 block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition" />
                            <x-input-error class="mt-2" :messages="$errors->get('sk_file')" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('employees.index') }}"
                       class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary-teal">Simpan Pegawai</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
