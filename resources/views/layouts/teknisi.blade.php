@props([
    'title' => 'Panel Teknisi — HidayahService',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }}</title>

        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-surface text-on-surface antialiased">
        <div class="min-h-screen flex flex-col">
            <header class="sticky top-0 z-20 bg-white border-b border-outline-variant">
                <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('teknisi.dashboard') }}" class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">engineering</span>
                            </span>
                            <span class="flex flex-col">
                                <span class="text-base font-bold text-on-surface leading-tight">HidayahService</span>
                                <span class="text-xs text-on-surface-variant leading-tight">Panel Teknisi • {{ Auth::user()->name }}</span>
                            </span>
                        </a>
                    </div>

                    <nav class="flex items-center gap-2" aria-label="Menu Teknisi">
                        <a href="{{ route('teknisi.dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('teknisi.dashboard', 'teknisi.servis.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-low' }}">
                            Daftar Tugas
                        </a>
                        <a href="{{ route('teknisi.laporan.index') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('teknisi.laporan.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-low' }}">
                            Riwayat & Laporan
                        </a>
                        <a href="{{ route('profile.edit') }}" class="px-3 py-2 rounded-lg text-sm font-semibold text-on-surface-variant hover:bg-surface-low">
                            Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}" data-confirm-logout>
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-error hover:bg-error-container">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">logout</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </nav>
                </div>
            </header>

            <main class="flex-1 max-w-5xl w-full mx-auto px-4 py-6 flex flex-col gap-6">
                @isset($header)
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
