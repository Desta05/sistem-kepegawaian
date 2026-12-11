<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-[#163d47]">Selamat Datang Kembali</h1>
        <p class="text-sm text-slate-500 mt-1">Masuk menggunakan akun kantor Anda untuk melanjutkan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700 font-semibold" />
            <x-text-input id="email" class="block mt-1.5 w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                          type="email" name="email" :value="old('email')" placeholder="nama@kantor.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-slate-700 font-semibold" />
            <x-text-input id="password" class="block mt-1.5 w-full rounded-xl border-slate-200 focus:border-teal-600 focus:ring-teal-600"
                          type="password" name="password" placeholder="••••••••" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-teal-700 shadow-sm focus:ring-teal-600" name="remember">
                <span class="ms-2 text-sm text-slate-600">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-semibold text-teal-700 hover:text-teal-900 transition" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary-teal w-full py-3 mt-2 text-sm">
            {{ __('Masuk ke Sistem') }}
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Akun Demo (Password: password)</p>
        <div class="grid grid-cols-1 gap-1.5 text-xs text-slate-600">
            <div class="flex justify-between bg-slate-50 px-3 py-1.5 rounded-lg">
                <span class="font-semibold text-teal-800">HR</span>
                <span class="font-mono">hr@kantor.com</span>
            </div>
            <div class="flex justify-between bg-slate-50 px-3 py-1.5 rounded-lg">
                <span class="font-semibold text-amber-700">Manajer</span>
                <span class="font-mono">manajer@kantor.com</span>
            </div>
            <div class="flex justify-between bg-slate-50 px-3 py-1.5 rounded-lg">
                <span class="font-semibold text-emerald-700">Pegawai</span>
                <span class="font-mono">pegawai@kantor.com</span>
            </div>
        </div>
    </div>
</x-guest-layout>
