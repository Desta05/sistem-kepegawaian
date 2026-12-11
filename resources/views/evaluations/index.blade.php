<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Evaluasi &amp; Pelaporan</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    @if (Auth::user()->isHr())
                        {{ $showTrashed ? __('Arsip Evaluasi Terhapus') : __('Daftar Evaluasi Kinerja') }}
                    @elseif (Auth::user()->isManager())
                        {{ __('Evaluasi Pegawai Departemen') }}
                    @else
                        {{ __('Riwayat Evaluasi Kinerja Saya') }}
                    @endif
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (Auth::user()->isEmployee() && Auth::user()->employee)
                    <a href="{{ route('evaluations.create') }}" class="btn-primary-teal">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Ajukan Evaluasi
                    </a>
                @endif

                @if (Auth::user()->isHr() || Auth::user()->isManager())
                    <a href="{{ route('evaluations.report') }}" class="btn-accent-gold">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Laporan &amp; PDF
                    </a>
                @endif

                @if (Auth::user()->isHr())
                    @if ($showTrashed)
                        <a href="{{ route('evaluations.index') }}"
                           class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-slate-200 transition">
                            Lihat Data Aktif
                        </a>
                    @else
                        <a href="{{ route('evaluations.index', ['trashed' => 1]) }}"
                           class="px-4 py-2.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-rose-100 transition">
                            Arsip Terhapus ({{ $trashedCount }})
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-5">
        <x-flash-message />

        @if (! Auth::user()->isHr() && ! Auth::user()->employee)
            <div class="glass-card p-6 border-l-4 border-amber-400">
                <p class="font-semibold text-slate-800">Profil kepegawaian Anda belum terhubung.</p>
                <p class="text-sm text-slate-500 mt-1">Silakan hubungi administrator HR untuk melengkapi data pegawai sebelum menggunakan modul evaluasi kinerja.</p>
            </div>
        @endif

        <!-- Filter & Search -->
        <div class="glass-card p-4">
            <form method="GET" action="{{ route('evaluations.index') }}" class="flex flex-col sm:flex-row gap-3">
                @if ($showTrashed)
                    <input type="hidden" name="trashed" value="1" />
                @endif

                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="{{ Auth::user()->isEmployee() ? 'Cari periode (misal: 2026-Q4)...' : 'Cari periode, NIP, atau nama pegawai...' }}"
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm focus:bg-white focus:border-teal-600 focus:ring-teal-600 transition" />
                </div>

                @if (Auth::user()->isHr())
                    <select name="department_id"
                            class="rounded-xl border-slate-200 bg-slate-50/70 text-sm py-2.5 focus:bg-white focus:border-teal-600 focus:ring-teal-600 transition">
                        <option value="">Semua Departemen</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected($departmentId === $department->id)>
                                {{ $department->code }} - {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <select name="status"
                        class="rounded-xl border-slate-200 bg-slate-50/70 text-sm py-2.5 focus:bg-white focus:border-teal-600 focus:ring-teal-600 transition">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="btn-primary-teal">Filter</button>
                    @if ($search !== '' || $status !== '' || $departmentId > 0)
                        <a href="{{ route('evaluations.index', $showTrashed ? ['trashed' => 1] : []) }}"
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
                            @if (! Auth::user()->isEmployee())
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Pegawai</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Departemen</th>
                            @endif
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Periode</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Skor &amp; Grade</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($evaluations as $evaluation)
                            <tr class="table-row-smooth">
                                @if (! Auth::user()->isEmployee())
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($evaluation->employee->photo)
                                                <img src="{{ Storage::url($evaluation->employee->photo) }}" alt="{{ $evaluation->employee->user->name }}"
                                                     class="h-10 w-10 rounded-full object-cover ring-2 ring-slate-100" />
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-teal-500 to-emerald-600 text-white flex items-center justify-center font-bold text-sm">
                                                    {{ strtoupper(substr($evaluation->employee->user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-semibold text-slate-900">{{ $evaluation->employee->user->name }}</div>
                                                <div class="font-mono text-xs text-slate-400">{{ $evaluation->employee->nip }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-slate-800">{{ $evaluation->employee->department->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $evaluation->employee->position->name }}</div>
                                    </td>
                                @endif
                                <td class="px-6 py-4 font-bold text-slate-900">{{ $evaluation->period }}</td>
                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $evaluation->evaluation_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($evaluation->total_score !== null)
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono font-bold text-slate-900">{{ number_format((float) $evaluation->total_score, 2) }}</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-extrabold {{ $evaluation->gradeBadgeClass() }}">
                                                {{ $evaluation->grade }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Belum dinilai</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $evaluation->statusBadgeClass() }}">
                                        {{ $evaluation->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-1.5">
                                    @if ($showTrashed)
                                        <form action="{{ route('evaluations.restore', $evaluation->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-semibold hover:bg-emerald-600 hover:text-white transition">
                                                Pulihkan
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('evaluations.show', $evaluation) }}"
                                           class="inline-flex items-center px-3 py-1.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold hover:bg-teal-700 hover:text-white transition">
                                            Detail
                                        </a>

                                        @can('update', $evaluation)
                                            <a href="{{ route('evaluations.edit', $evaluation) }}"
                                               class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-xl text-xs font-semibold hover:bg-amber-500 hover:text-white transition">
                                                Revisi
                                            </a>
                                        @endcan

                                        @can('review', $evaluation)
                                            <a href="{{ route('evaluations.show', $evaluation) }}#review-form"
                                               class="inline-flex items-center px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-xl text-xs font-semibold hover:bg-indigo-600 hover:text-white transition">
                                                Nilai KPI
                                            </a>
                                        @endcan

                                        @can('verify', $evaluation)
                                            <a href="{{ route('evaluations.show', $evaluation) }}#verify-form"
                                               class="inline-flex items-center px-3 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-semibold hover:bg-emerald-600 hover:text-white transition">
                                                Verifikasi
                                            </a>
                                        @endcan

                                        @can('delete', $evaluation)
                                            <form action="{{ route('evaluations.destroy', $evaluation) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus evaluasi kinerja ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold hover:bg-rose-600 hover:text-white transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->isEmployee() ? 5 : 7 }}" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada data evaluasi kinerja yang ditemukan.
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
