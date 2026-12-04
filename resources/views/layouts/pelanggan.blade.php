@props([
    'title' => 'Portal Pelanggan — HidayahService',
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
            <header class="sticky top-0 z-20 bg-white border-b border-outline-variant print:hidden">
                <div class="max-w-4xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('pelanggan.dashboard') }}" class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">smartphone</span>
                        </span>
                        <span class="flex flex-col">
                            <span class="text-base font-bold text-on-surface leading-tight">HidayahService</span>
                            <span class="text-xs text-on-surface-variant leading-tight">Portal Pelanggan • {{ Auth::user()->name }}</span>
                        </span>
                    </a>

                    <nav class="flex items-center gap-2" aria-label="Menu Pelanggan">
                        <a href="{{ route('pelanggan.dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('pelanggan.dashboard', 'pelanggan.servis.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-low' }}">
                            Servis Saya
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

            <main class="flex-1 max-w-4xl w-full mx-auto px-4 py-6 flex flex-col gap-6 print:p-0 print:max-w-none">
                @isset($header)
                    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
