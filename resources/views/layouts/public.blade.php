@props([
    'title' => config('app.name', 'HidayahService'),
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
        <div class="min-h-screen flex flex-col justify-between">
            <header class="sticky top-0 z-20 bg-white border-b border-outline-variant px-4 py-3">
                <div class="max-w-md mx-auto flex items-center justify-between gap-3">
                    @isset($topLeft)
                        {{ $topLeft }}
                    @else
                        <a href="{{ route('tracking.index') }}" class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">smartphone</span>
                            </span>
                            <span class="flex flex-col">
                                <span class="text-base font-semibold text-on-surface leading-tight">HidayahService</span>
                                <span class="text-xs text-on-surface-variant leading-tight">Layanan Perbaikan Ponsel</span>
                            </span>
                        </a>
                    @endisset

                    @isset($topRight)
                        {{ $topRight }}
                    @endisset
                </div>
            </header>

            <main class="flex-1 w-full max-w-md mx-auto px-4 py-6 flex flex-col justify-center gap-6">
                {{ $slot }}
            </main>

            <footer class="w-full max-w-md mx-auto px-4 py-4 text-center">
                <p class="text-xs text-outline">
                    HidayahService — Sistem Manajemen Servis HP
                </p>
            </footer>
        </div>
    </body>
</html>
