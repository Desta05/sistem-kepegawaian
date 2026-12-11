<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMPEG') }} — Login</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased app-canvas text-slate-800" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
        <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 relative overflow-hidden">
            <!-- Decorative Ambient Orbs -->
            <div class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-teal-400/20 blur-3xl animate-float-slow"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-amber-300/25 blur-3xl animate-float-slow" style="animation-delay: 2s;"></div>

            <div class="w-full max-w-md relative z-10 animate-scale-in">
                <div class="text-center mb-6">
                    <a href="/" class="inline-flex items-center gap-3 group">
                        <div class="h-12 w-12 rounded-2xl sidebar-gradient flex items-center justify-center shadow-lg shadow-teal-900/20 transition-transform duration-300 group-hover:scale-105">
                            <svg class="w-7 h-7 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <div class="text-2xl font-extrabold tracking-tight text-[#163d47]">SIMPEG</div>
                            <div class="text-xs font-medium text-slate-500">Sistem Informasi Kepegawaian</div>
                        </div>
                    </a>
                </div>

                <div class="glass-card p-7 sm:p-8 shadow-xl shadow-teal-950/10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
