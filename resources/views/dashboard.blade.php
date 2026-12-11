<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-medium text-teal-700">Ringkasan Sistem</p>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="space-y-7">
        <x-flash-message />

        @if (Auth::user()->isHr())
            <!-- Welcome Banner -->
            <div class="relative overflow-hidden rounded-3xl sidebar-gradient p-6 sm:p-7 text-white shadow-lg shadow-teal-950/15 animate-fade-up">
                <div class="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full bg-emerald-400/20 blur-2xl"></div>
                <div class="pointer-events-none absolute right-24 -bottom-16 h-44 w-44 rounded-full bg-amber-300/20 blur-2xl"></div>

                <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-emerald-200 backdrop-blur-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Panel Administrator HR
                        </span>
                        <h3 class="mt-3 text-2xl font-extrabold tracking-tight">
                            Halo, {{ Auth::user()->name }}
                        </h3>
                        <p class="mt-1 text-sm text-teal-100/85 max-w-xl">
                            Kelola struktur departemen, jabatan, serta data pegawai perusahaan dengan cepat dan terorganisir.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2.5 shrink-0">
                        <a href="{{ route('employees.create') }}" class="btn-accent-gold">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Pegawai
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3 Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <a href="{{ route('employees.index') }}" class="card-interactive p-6 block animate-fade-up stagger-1 group">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pegawai</p>
                            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['employees'] }}</p>
                            <p class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 group-hover:translate-x-1 transition-transform">
                                Kelola data pegawai
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </p>
                        </div>
                        <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-600 text-white flex items-center justify-center shadow-md shadow-emerald-500/25">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('departments.index') }}" class="card-interactive p-6 block animate-fade-up stagger-2 group">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Departemen</p>
                            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['departments'] }}</p>
                            <p class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-sky-600 group-hover:translate-x-1 transition-transform">
                                Kelola departemen
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </p>
                        </div>
                        <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-sky-400 to-indigo-500 text-white flex items-center justify-center shadow-md shadow-sky-500/25">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                </a>

                <a href="{{ route('positions.index') }}" class="card-interactive p-6 block animate-fade-up stagger-3 group">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Jabatan</p>
                            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['positions'] }}</p>
                            <p class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-amber-600 group-hover:translate-x-1 transition-transform">
                                Kelola jabatan
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </p>
                        </div>
                        <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center shadow-md shadow-amber-500/25">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Quick Access Departemen (Inspired by Reference 1 & 2) -->
            @if ($departments->isNotEmpty())
                <div class="animate-fade-up stagger-3">
                    <div class="flex items-center justify-between mb-3.5">
                        <h3 class="text-base font-bold text-slate-800">Departemen Utama</h3>
                        <a href="{{ route('departments.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900 transition">
                            Lihat semua &rarr;
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @php
                            $palette = [
                                'from-teal-400 to-emerald-500',
                                'from-sky-400 to-blue-500',
                                'from-amber-400 to-orange-500',
                                'from-rose-400 to-pink-500',
                            ];
                        @endphp
                        @foreach ($departments as $i => $dept)
                            <a href="{{ route('employees.index', ['department_id' => $dept->id]) }}"
                               class="card-interactive p-5 block">
                                <div class="flex items-center justify-between">
                                    <div class="h-11 w-11 rounded-xl bg-gradient-to-br {{ $palette[$i % count($palette)] }} text-white font-bold text-xs flex items-center justify-center shadow-sm">
                                        {{ $dept->code }}
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                                        {{ $dept->employees_count }} orang
                                    </span>
                                </div>
                                <h4 class="mt-4 font-bold text-slate-800 text-sm truncate">{{ $dept->name }}</h4>
                                <p class="text-xs text-slate-400 mt-0.5">Klik untuk filter pegawai</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Recent Employees Table -->
            <div class="glass-card overflow-hidden animate-fade-up stagger-4">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Pegawai Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">5 pegawai terakhir yang terdaftar dalam sistem</p>
                    </div>
                    <a href="{{ route('employees.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900 transition">
                        Lihat semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50/70">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Pegawai</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">NIP</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Departemen</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Jabatan</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tgl Masuk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentEmployees as $emp)
                                <tr class="table-row-smooth">
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center gap-3">
                                            @if ($emp->photo)
                                                <img src="{{ Storage::url($emp->photo) }}" alt="{{ $emp->user->name }}"
                                                     class="h-9 w-9 rounded-full object-cover ring-2 ring-slate-100" />
                                            @else
                                                <div class="h-9 w-9 rounded-full bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-xs">
                                                    {{ strtoupper(substr($emp->user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('employees.show', $emp) }}" class="font-semibold text-slate-900 hover:text-teal-700 transition">
                                                    {{ $emp->user->name }}
                                                </a>
                                                <div class="text-xs text-slate-400">{{ $emp->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5 font-mono text-xs font-semibold text-slate-600">{{ $emp->nip }}</td>
                                    <td class="px-6 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700">
                                            {{ $emp->department->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-slate-700">{{ $emp->position->name }}</td>
                                    <td class="px-6 py-3.5 text-slate-500 whitespace-nowrap">{{ $emp->join_date->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                        Belum ada data pegawai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- Manager & Employee Profile Summary -->
            <div class="relative overflow-hidden rounded-3xl sidebar-gradient p-6 sm:p-8 text-white shadow-lg shadow-teal-950/15 animate-fade-up">
                <div class="pointer-events-none absolute -right-12 -top-12 h-52 w-52 rounded-full bg-emerald-400/20 blur-2xl"></div>
                <div class="pointer-events-none absolute right-28 -bottom-16 h-44 w-44 rounded-full bg-amber-300/20 blur-2xl"></div>

                <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                    <div class="flex items-center gap-5">
                        @if ($employee?->photo)
                            <img src="{{ Storage::url($employee->photo) }}" alt="{{ Auth::user()->name }}"
                                 class="h-20 w-20 rounded-2xl object-cover ring-2 ring-amber-300/80 shadow-lg" />
                        @else
                            <div class="h-20 w-20 rounded-2xl bg-gradient-to-br from-amber-300 to-amber-500 text-[#163d47] flex items-center justify-center font-extrabold text-3xl shadow-lg">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-white/15 text-emerald-200">
                                {{ Auth::user()->isManager() ? 'Manajer' : 'Pegawai' }}
                            </span>
                            <h3 class="mt-2 text-2xl font-extrabold tracking-tight">{{ Auth::user()->name }}</h3>
                            <p class="text-sm text-teal-100/80">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    @if ($employee)
                        <a href="{{ route('my-profile.show', $employee) }}" class="btn-accent-gold shrink-0">
                            Lihat &amp; Edit Profil Saya
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            @if ($employee)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="card-interactive p-5 animate-fade-up stagger-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">NIP</p>
                        <p class="mt-2 font-mono text-lg font-bold text-[#163d47]">{{ $employee->nip }}</p>
                    </div>
                    <div class="card-interactive p-5 animate-fade-up stagger-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Departemen</p>
                        <p class="mt-2 text-lg font-bold text-slate-800">{{ $employee->department->name }}</p>
                    </div>
                    <div class="card-interactive p-5 animate-fade-up stagger-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jabatan</p>
                        <p class="mt-2 text-lg font-bold text-slate-800">{{ $employee->position->name }}</p>
                    </div>
                    <div class="card-interactive p-5 animate-fade-up stagger-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal Masuk</p>
                        <p class="mt-2 text-lg font-bold text-slate-800">{{ $employee->join_date->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="glass-card p-6 animate-fade-up stagger-4">
                    <h4 class="text-base font-bold text-slate-900 mb-4">Informasi Kontak &amp; Dokumen</h4>
                    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-5 text-sm">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nomor Telepon</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $employee->phone ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat</dt>
                            <dd class="mt-1 font-medium text-slate-700">{{ $employee->address ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">File SK</dt>
                            <dd class="mt-1">
                                @if ($employee->sk_file)
                                    <a href="{{ Storage::url($employee->sk_file) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 hover:text-teal-900 underline">
                                        Unduh / Lihat SK
                                    </a>
                                @else
                                    <span class="text-slate-400">Belum tersedia</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            @else
                <div class="glass-card p-8 text-center">
                    <p class="text-slate-700 font-semibold">Data kepegawaian Anda belum terhubung.</p>
                    <p class="text-sm text-slate-500 mt-1">Silakan hubungi tim HR untuk melengkapi profil Anda.</p>
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
