<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-medium text-teal-700">Personal</p>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">
                {{ __('Profil Saya') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="glass-card p-8 text-center">
            <p class="text-slate-800 font-bold">Data kepegawaian Anda belum terdaftar.</p>
            <p class="text-sm text-slate-500 mt-1">Silakan hubungi tim HR untuk melengkapi profil kepegawaian Anda.</p>
        </div>
    </div>
</x-app-layout>
