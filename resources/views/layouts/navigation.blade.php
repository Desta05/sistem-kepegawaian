@php
    $user = Auth::user();
    $userPhoto = $user->employee?->photo;
    $roleLabel = match ($user->role) {
        'hr' => 'HR Admin',
        'manager' => 'Manajer',
        default => 'Pegawai',
    };
    $roleBadgeClass = match ($user->role) {
        'hr' => 'bg-emerald-400/20 text-emerald-200 border border-emerald-300/30',
        'manager' => 'bg-amber-400/20 text-amber-200 border border-amber-300/30',
        default => 'bg-sky-400/20 text-sky-200 border border-sky-300/30',
    };
@endphp

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 w-72 sidebar-gradient text-white flex flex-col justify-between shadow-2xl transform transition-transform duration-300 ease-out lg:translate-x-0">
    <!-- Top Section -->
    <div class="p-6 flex flex-col gap-6 overflow-y-auto">
        <!-- Brand -->
        <div class="flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shadow-lg shadow-emerald-950/30 transition-transform duration-300 group-hover:scale-105">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-lg tracking-tight leading-none text-white">SIMPEG</div>
                    <div class="text-[11px] text-teal-200/75 mt-1 tracking-wide">Kepegawaian Modern</div>
                </div>
            </a>

            <button @click="sidebarOpen = false" type="button" class="lg:hidden p-1.5 rounded-lg text-teal-200 hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- User Profile Mini Card (Inspired by Reference 3) -->
        <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex flex-col items-center text-center backdrop-blur-sm">
            <div class="relative">
                @if ($userPhoto)
                    <img src="{{ Storage::url($userPhoto) }}" alt="{{ $user->name }}"
                         class="h-16 w-16 rounded-full object-cover ring-2 ring-amber-300/80 ring-offset-2 ring-offset-[#19444e] shadow-md" />
                @else
                    <div class="h-16 w-16 rounded-full bg-gradient-to-br from-amber-300 to-amber-500 text-[#163d47] flex items-center justify-center font-extrabold text-xl ring-2 ring-amber-200/80 ring-offset-2 ring-offset-[#19444e] shadow-md">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <span class="absolute bottom-0 right-0 h-3.5 w-3.5 rounded-full bg-emerald-400 ring-2 ring-[#19444e]"></span>
            </div>

            <div class="mt-3 font-semibold text-sm text-white truncate max-w-full">{{ $user->name }}</div>
            <div class="text-xs text-teal-200/75 truncate max-w-full">{{ $user->email }}</div>
            <span class="mt-2.5 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $roleBadgeClass }}">
                {{ $roleLabel }}
            </span>
        </div>

        <!-- Menu Items -->
        <nav class="space-y-1.5">
            <div class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-widest text-teal-200/50">
                Menu Utama
            </div>

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'sidebar-link-active' : 'sidebar-link' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            @if ($user->isHr())
                <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-teal-200/50">
                    Manajemen HR
                </div>

                <a href="{{ route('departments.index') }}"
                   class="{{ request()->routeIs('departments.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Departemen</span>
                </a>

                <a href="{{ route('positions.index') }}"
                   class="{{ request()->routeIs('positions.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>Jabatan</span>
                </a>

                <a href="{{ route('employees.index') }}"
                   class="{{ request()->routeIs('employees.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Data Pegawai</span>
                </a>

                <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-teal-200/50">
                    Evaluasi &amp; Pelaporan
                </div>

                <a href="{{ route('evaluation-criteria.index') }}"
                   class="{{ request()->routeIs('evaluation-criteria.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>Kriteria KPI</span>
                </a>

                <a href="{{ route('evaluations.index') }}"
                   class="{{ request()->routeIs('evaluations.index', 'evaluations.show', 'evaluations.create', 'evaluations.edit') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Evaluasi Kinerja</span>
                </a>

                <a href="{{ route('evaluations.report') }}"
                   class="{{ request()->routeIs('evaluations.report') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Laporan Evaluasi</span>
                </a>
            @else
                <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-teal-200/50">
                    Personal
                </div>

                <a href="{{ route('my-profile.index') }}"
                   class="{{ request()->routeIs('my-profile.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Profil Saya</span>
                </a>

                <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-teal-200/50">
                    Evaluasi Kinerja
                </div>

                <a href="{{ route('evaluations.index') }}"
                   class="{{ request()->routeIs('evaluations.index', 'evaluations.show', 'evaluations.edit') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $user->isManager() ? 'Evaluasi Departemen' : 'Evaluasi Saya' }}</span>
                </a>

                @if ($user->isEmployee())
                    <a href="{{ route('evaluations.create') }}"
                       class="{{ request()->routeIs('evaluations.create') ? 'sidebar-link-active' : 'sidebar-link' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Ajukan Evaluasi</span>
                    </a>
                @endif

                @if ($user->isManager())
                    <a href="{{ route('evaluations.report') }}"
                       class="{{ request()->routeIs('evaluations.report') ? 'sidebar-link-active' : 'sidebar-link' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Laporan Evaluasi</span>
                    </a>
                @endif
            @endif
        </nav>
    </div>

    <!-- Bottom Actions -->
    <div class="p-4 border-t border-white/10 space-y-1">
        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Pengaturan Akun</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-rose-200/90 hover:text-white hover:bg-rose-500/20 transition-all duration-200">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
