@props([
    'title' => 'Panel Admin — HidayahService',
])

@php
    $navItems = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Servis', 'icon' => 'build', 'route' => 'admin.servis.index', 'active' => request()->routeIs('admin.servis.*')],
        ['label' => 'Manajemen Akun', 'icon' => 'group', 'route' => 'admin.akun.index', 'active' => request()->routeIs('admin.akun.*')],
        ['label' => 'Kategori HP', 'icon' => 'devices', 'route' => 'admin.kategori-hp.index', 'active' => request()->routeIs('admin.kategori-hp.*')],
        ['label' => 'Stok Sparepart', 'icon' => 'inventory_2', 'route' => 'admin.stok-sparepart.index', 'active' => request()->routeIs('admin.stok-sparepart.*')],
        ['label' => 'Laporan', 'icon' => 'bar_chart', 'route' => 'admin.laporan.index', 'active' => request()->routeIs('admin.laporan.*')],
        ['label' => 'Pengaturan Persentase', 'icon' => 'percent', 'route' => 'admin.pengaturan.index', 'active' => request()->routeIs('admin.pengaturan.*')],
        ['label' => 'Pengaturan Metode Pembayaran', 'icon' => 'payments', 'route' => 'admin.pengaturan-pembayaran.index', 'active' => request()->routeIs('admin.pengaturan-pembayaran.*')],
        ['label' => 'Pengaturan Landing Page', 'icon' => 'storefront', 'route' => 'admin.pengaturan-landing.index', 'active' => request()->routeIs('admin.pengaturan-landing.*')],
    ];
@endphp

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
    <body class="font-sans bg-surface text-on-surface antialiased" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex">
            {{-- Mobile Backdrop --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 z-30 bg-on-surface/40 lg:hidden print:hidden"
                style="display: none;"
            ></div>

            {{-- Sidebar 260px --}}
            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                class="fixed inset-y-0 left-0 z-40 w-[260px] bg-white border-r border-outline-variant flex flex-col justify-between transition-transform duration-200 lg:static lg:shrink-0 print:hidden"
            >
                <div class="flex flex-col">
                    <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">smartphone</span>
                            </span>
                            <span class="flex flex-col">
                                <span class="text-base font-bold text-on-surface leading-tight">HidayahService</span>
                                <span class="text-xs text-on-surface-variant leading-tight">Panel Admin</span>
                            </span>
                        </a>
                        <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1 text-on-surface-variant hover:text-on-surface">
                            <span class="material-symbols-outlined text-xl" aria-hidden="true">close</span>
                        </button>
                    </div>

                    <nav class="p-3 flex flex-col gap-1" aria-label="Menu Admin">
                        @foreach ($navItems as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors duration-120 {{ $item['active'] ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-low hover:text-on-surface' }}"
                            >
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="p-4 border-t border-outline-variant flex flex-col gap-3">
                    <div class="flex flex-col">
                        <span class="text-sm font-semibold text-on-surface truncate">{{ Auth::user()->name }}</span>
                        <span class="text-xs text-on-surface-variant truncate">Admin / Pemilik Toko</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('profile.edit') }}" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-low">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">person</span>
                            <span>Profil</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" data-confirm-logout class="flex-1">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-error hover:bg-error-container">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">logout</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            {{-- Main Content --}}
            <div class="flex-1 flex flex-col min-w-0">
                <header class="sticky top-0 z-20 bg-white border-b border-outline-variant px-4 lg:px-8 py-3 flex items-center justify-between gap-4 print:hidden">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = true" class="lg:hidden p-1.5 rounded-lg border border-outline-variant text-on-surface">
                            <span class="material-symbols-outlined text-xl" aria-hidden="true">menu</span>
                        </button>
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>
                    @isset($headerActions)
                        <div class="flex items-center gap-2">
                            {{ $headerActions }}
                        </div>
                    @endisset
                </header>

                <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto flex flex-col gap-6 print:p-0 print:max-w-none">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
