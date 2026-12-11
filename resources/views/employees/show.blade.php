<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Manajemen HR &middot; Pegawai</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Detail Pegawai') }}
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('employees.edit', $employee) }}" class="btn-accent-gold">Edit</a>
                <a href="{{ route('employees.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="relative overflow-hidden rounded-3xl sidebar-gradient p-6 sm:p-8 text-white shadow-lg shadow-teal-950/15">
            <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full bg-emerald-400/20 blur-2xl"></div>
            <div class="relative flex flex-col sm:flex-row items-start sm:items-center gap-6">
                @if ($employee->photo)
                    <img src="{{ Storage::url($employee->photo) }}" alt="{{ $employee->user->name }}"
                         class="h-24 w-24 rounded-2xl object-cover ring-2 ring-amber-300/80 shadow-lg" />
                @else
                    <div class="h-24 w-24 rounded-2xl bg-gradient-to-br from-amber-300 to-amber-500 text-[#163d47] flex items-center justify-center font-extrabold text-3xl shadow-lg">
                        {{ strtoupper(substr($employee->user->name, 0, 1)) }}
                    </div>
                @endif

                <div>
                    <h3 class="text-2xl font-extrabold">{{ $employee->user->name }}</h3>
                    <p class="text-sm text-teal-100/80">{{ $employee->user->email }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-emerald-200">
                            {{ $employee->position->name }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-amber-200">
                            {{ $employee->department->code }} &middot; {{ $employee->department->name }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card p-6 sm:p-8">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div class="p-4 rounded-2xl bg-slate-50/80">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">NIP</dt>
                    <dd class="font-mono font-bold text-slate-900 mt-1 text-base">{{ $employee->nip }}</dd>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50/80">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Role Akun</dt>
                    <dd class="font-bold text-slate-900 mt-1 text-base uppercase">{{ $employee->user->role }}</dd>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50/80">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal Masuk</dt>
                    <dd class="font-semibold text-slate-900 mt-1">{{ $employee->join_date->format('d F Y') }}</dd>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50/80">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nomor Telepon</dt>
                    <dd class="font-semibold text-slate-900 mt-1">{{ $employee->phone ?: '-' }}</dd>
                </div>
                <div class="sm:col-span-2 p-4 rounded-2xl bg-slate-50/80">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat</dt>
                    <dd class="font-medium text-slate-800 mt-1">{{ $employee->address ?: '-' }}</dd>
                </div>
                <div class="sm:col-span-2 p-4 rounded-2xl bg-slate-50/80">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dokumen SK</dt>
                    <dd class="mt-2">
                        @if ($employee->sk_file)
                            <a href="{{ Storage::url($employee->sk_file) }}" target="_blank" class="btn-primary-teal">
                                Lihat / Unduh File SK
                            </a>
                        @else
                            <span class="text-slate-400">Belum ada file SK yang diunggah.</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</x-app-layout>
