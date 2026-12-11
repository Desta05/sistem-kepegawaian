<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Evaluasi &amp; Pelaporan</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Laporan Rekapitulasi Evaluasi Kinerja') }}
                </h2>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('evaluations.report.pdf', request()->only(['start_date', 'end_date', 'status'])) }}"
                   class="btn-accent-gold">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Unduh Format PDF
                </a>
                <a href="{{ route('evaluations.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700 transition">
                    &larr; Daftar Evaluasi
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <x-flash-message />

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card-interactive p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Evaluasi</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $summary['total'] }}</p>
            </div>
            <div class="card-interactive p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Disetujui HR</p>
                <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ $summary['approved'] }}</p>
            </div>
            <div class="card-interactive p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu Verifikasi HR</p>
                <p class="mt-2 text-3xl font-extrabold text-indigo-700">{{ $summary['reviewed'] }}</p>
            </div>
            <div class="card-interactive p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rata-Rata Skor</p>
                <p class="mt-2 text-3xl font-extrabold text-teal-800">
                    {{ $summary['average_score'] !== null ? number_format($summary['average_score'], 2) : '-' }}
                </p>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="glass-card p-5">
            <form method="GET" action="{{ route('evaluations.report') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div>
                    <x-input-label for="start_date" value="Tanggal Mulai" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="start_date" name="start_date" type="date"
                                  class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:border-teal-600 focus:ring-teal-600"
                                  :value="$filters['start_date'] ?? ''" />
                    <x-input-error class="mt-1" :messages="$errors->get('start_date')" />
                </div>

                <div>
                    <x-input-label for="end_date" value="Tanggal Akhir" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="end_date" name="end_date" type="date"
                                  class="mt-1 block w-full rounded-xl border-slate-200 text-sm focus:border-teal-600 focus:ring-teal-600"
                                  :value="$filters['end_date'] ?? ''" />
                    <x-input-error class="mt-1" :messages="$errors->get('end_date')" />
                </div>

                <div>
                    <x-input-label for="status" value="Status Evaluasi" class="text-xs font-semibold text-slate-700" />
                    <select id="status" name="status"
                            class="mt-1 block w-full rounded-xl border-slate-200 bg-slate-50/70 text-sm py-2.5 focus:bg-white focus:border-teal-600 focus:ring-teal-600">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-1" :messages="$errors->get('status')" />
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn-primary-teal flex-1">Terapkan Filter</button>
                    @if (! empty($filters['start_date']) || ! empty($filters['end_date']) || ! empty($filters['status']))
                        <a href="{{ route('evaluations.report') }}"
                           class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition flex items-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Report Table -->
        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Pegawai</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Departemen</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Periode</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Skor</th>
                            <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Grade</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Verifikator HR</th>
                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($evaluations as $evaluation)
                            <tr class="table-row-smooth">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $evaluation->employee->user->name }}</div>
                                    <div class="font-mono text-xs text-slate-400">{{ $evaluation->employee->nip }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-slate-800 font-medium">{{ $evaluation->employee->department->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $evaluation->employee->position->name }}</div>
                                </td>
                                <td class="px-5 py-4 font-bold text-slate-800">{{ $evaluation->period }}</td>
                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">{{ $evaluation->evaluation_date->format('d M Y') }}</td>
                                <td class="px-5 py-4 text-center font-mono font-bold text-slate-900">
                                    {{ $evaluation->total_score !== null ? number_format((float) $evaluation->total_score, 2) : '-' }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if ($evaluation->grade)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-extrabold {{ $evaluation->gradeBadgeClass() }}">
                                            {{ $evaluation->grade }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $evaluation->statusBadgeClass() }}">
                                        {{ $evaluation->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $evaluation->hrVerifier?->name ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('evaluations.show', $evaluation) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold hover:bg-teal-700 hover:text-white transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-slate-400">
                                    Tidak ada data evaluasi kinerja sesuai filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($evaluations->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $evaluations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
