<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-teal-700">Evaluasi &amp; Pelaporan &middot; Master KPI</p>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    {{ __('Kriteria Penilaian KPI') }}
                </h2>
            </div>
            <a href="{{ route('evaluation-criteria.create') }}" class="btn-primary-teal">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kriteria
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        <x-flash-message />

        <div class="glass-card p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-bold {{ $totalWeight === 100 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                    Total Bobot Aktif: {{ $totalWeight }}%
                </span>
                <span class="text-xs text-slate-500">
                    @if ($totalWeight === 100)
                        Komposisi bobot KPI sudah ideal (100%).
                    @else
                        Disarankan total bobot seluruh kriteria berjumlah 100% (sistem tetap menormalisasi secara proporsional).
                    @endif
                </span>
            </div>
        </div>

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Kriteria</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Bobot (%)</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Deskripsi</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Digunakan</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($criteria as $index => $criterion)
                            <tr class="table-row-smooth">
                                <td class="px-6 py-4 text-slate-400 font-medium">{{ $criteria->firstItem() + $index }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $criterion->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl font-mono text-xs font-bold bg-teal-50 text-teal-800 border border-teal-200/70">
                                        {{ $criterion->weight }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600 max-w-md">{{ $criterion->description ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                        {{ $criterion->evaluation_scores_count }} evaluasi
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('evaluation-criteria.edit', $criterion) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-xl text-xs font-semibold hover:bg-amber-500 hover:text-white transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('evaluation-criteria.destroy', $criterion) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kriteria KPI ini?')">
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
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada kriteria penilaian KPI.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($criteria->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $criteria->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
