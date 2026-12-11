<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Manajemen HR</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Data Pegawai') }}
                </h2>
            </div>
            <a href="{{ route('employees.create') }}" class="btn-primary-teal">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Pegawai
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        <x-flash-message />

        <!-- Pill Search & Filter Bar (Inspired by Reference 2 & 3) -->
        <div class="glass-card p-4">
            <form method="GET" action="{{ route('employees.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari NIP, nama pegawai, atau email..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:border-teal-600 focus:ring-teal-600 transition" />
                </div>

                <select name="department_id"
                        class="rounded-xl border-slate-200 bg-slate-50/70 text-sm py-2.5 focus:bg-white focus:border-teal-600 focus:ring-teal-600 transition">
                    <option value="">Semua Departemen</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected($departmentId === $department->id)>
                            {{ $department->code }} - {{ $department->name }}
                        </option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="btn-primary-teal">Filter</button>
                    @if ($search !== '' || $departmentId > 0)
                        <a href="{{ route('employees.index') }}"
                           class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition flex items-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Pegawai</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">NIP</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Departemen</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Jabatan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tgl Masuk</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($employees as $employee)
                            @php
                                $roleBadge = match ($employee->user->role) {
                                    'hr' => ['HR', 'bg-teal-50 text-teal-800 border border-teal-200'],
                                    'manager' => ['Manajer', 'bg-amber-50 text-amber-800 border border-amber-200'],
                                    default => ['Pegawai', 'bg-emerald-50 text-emerald-800 border border-emerald-200'],
                                };
                            @endphp
                            <tr class="table-row-smooth">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($employee->photo)
                                            <img src="{{ Storage::url($employee->photo) }}" alt="{{ $employee->user->name }}"
                                                 class="h-10 w-10 rounded-full object-cover ring-2 ring-slate-100" />
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-teal-500 to-emerald-600 text-white flex items-center justify-center font-bold text-sm shadow-xs">
                                                {{ strtoupper(substr($employee->user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-semibold text-slate-900">{{ $employee->user->name }}</div>
                                            <div class="text-xs text-slate-400">{{ $employee->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-700">{{ $employee->nip }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $employee->department->name }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $employee->position->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $roleBadge[1] }}">
                                        {{ $roleBadge[0] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                    {{ $employee->join_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-1.5">
                                    <a href="{{ route('employees.show', $employee) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold hover:bg-teal-700 hover:text-white transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-xl text-xs font-semibold hover:bg-amber-500 hover:text-white transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus pegawai dan akun login ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold hover:bg-rose-600 hover:text-white transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada data pegawai yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($employees->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
