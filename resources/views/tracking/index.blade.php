@php
    $safeExternalUrl = static function (?string $url): ?string {
        if (! filled($url)) {
            return null;
        }
        $scheme = parse_url($url, PHP_URL_SCHEME);
        return in_array(strtolower((string) $scheme), ['http', 'https'], true) ? $url : null;
    };
    $safeWaUrl = $safeExternalUrl($landing?->whatsapp_url);
    $safeIgUrl = $safeExternalUrl($landing?->instagram_url);
    $safeTiktokUrl = $safeExternalUrl($landing?->tiktok_url);
    $waUrl = $safeWaUrl ?? '#kontak';
    $waIsExternal = $safeWaUrl !== null;
    $igUrl = $safeIgUrl ?? '#kontak';
    $igIsExternal = $safeIgUrl !== null;
    $tiktokUrl = $safeTiktokUrl ?? '#kontak';
    $tiktokIsExternal = $safeTiktokUrl !== null;
    $hasOperasional = filled($landing?->hari_buka) && filled($landing?->jam_buka) && filled($landing?->hari_tutup) && filled($landing?->jam_tutup);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HidayahService — Solusi Perbaikan Smartphone Anda</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .blob-frame {
            border-radius: 44% 56% 52% 48% / 48% 42% 58% 52%;
        }
    </style>
</head>
<body class="min-h-screen bg-surface text-on-surface font-sans antialiased">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-40 bg-surface-card border-b border-outline-variant shadow-sm" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-6">
            <a href="#beranda" class="flex items-center gap-2 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-primary text-on-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">smartphone</span>
                </span>
                <span class="text-lg font-bold text-primary">HidayahService</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6">
                <a href="#beranda" class="inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:text-primary-deep transition-colors">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">home</span>
                    <span>Beranda</span>
                </a>
                <a href="#profil" class="text-sm text-on-surface-variant hover:text-primary transition-colors">Profil</a>
                <a href="#keunggulan" class="text-sm text-on-surface-variant hover:text-primary transition-colors">Keunggulan</a>
                <a href="#layanan" class="text-sm text-on-surface-variant hover:text-primary transition-colors">Layanan</a>
                <a href="#brand" class="text-sm text-on-surface-variant hover:text-primary transition-colors">Brand</a>
                <a href="#faq" class="text-sm text-on-surface-variant hover:text-primary transition-colors">FAQ</a>
                <a href="#kontak" class="text-sm text-on-surface-variant hover:text-primary transition-colors">Kontak</a>
            </nav>

            <div class="hidden lg:flex items-center gap-2 shrink-0">
                <a href="#cek-status" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-bold shadow-sm hover:bg-primary-deep transition-colors">
                    <span>Cek Status Servis</span>
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-surface-card text-primary border border-outline-variant text-sm font-bold hover:bg-primary-soft transition-colors">
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-surface-card text-primary border border-outline-variant text-sm font-bold hover:bg-primary-soft transition-colors">
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-outline-variant text-on-surface"
            >
                <span class="material-symbols-outlined text-2xl" aria-hidden="true">menu</span>
            </button>
        </div>

        {{-- Mobile dropdown --}}
        <div x-show="mobileMenuOpen" style="display: none;" class="lg:hidden border-t border-outline-variant bg-surface-card px-6 py-4">
            <div class="flex flex-col gap-2">
                <a href="#beranda" @click="mobileMenuOpen = false" class="inline-flex items-center gap-2 py-2 text-sm font-bold text-primary">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">home</span>
                    <span>Beranda</span>
                </a>
                <a href="#profil" @click="mobileMenuOpen = false" class="py-2 text-sm text-on-surface-variant">Profil</a>
                <a href="#keunggulan" @click="mobileMenuOpen = false" class="py-2 text-sm text-on-surface-variant">Keunggulan</a>
                <a href="#layanan" @click="mobileMenuOpen = false" class="py-2 text-sm text-on-surface-variant">Layanan</a>
                <a href="#brand" @click="mobileMenuOpen = false" class="py-2 text-sm text-on-surface-variant">Brand</a>
                <a href="#faq" @click="mobileMenuOpen = false" class="py-2 text-sm text-on-surface-variant">FAQ</a>
                <a href="#kontak" @click="mobileMenuOpen = false" class="py-2 text-sm text-on-surface-variant">Kontak</a>
                <div class="pt-2 flex flex-col gap-2">
                    <a href="#cek-status" @click="mobileMenuOpen = false" class="w-full text-center py-2.5 rounded-xl bg-primary text-on-primary text-sm font-bold">Cek Status Servis</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="w-full text-center py-2.5 rounded-xl border border-outline-variant text-primary text-sm font-bold">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="w-full text-center py-2.5 rounded-xl border border-outline-variant text-primary text-sm font-bold">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        {{-- 1. BERANDA (HERO) --}}
        <section id="beranda" class="bg-gradient-to-br from-primary to-primary-deep text-on-primary py-16 pb-24">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 flex flex-col items-start gap-6">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-tertiary text-on-tertiary text-xs font-bold tracking-wide">
                        Spesialis Perbaikan Smartphone
                    </span>

                    <h1 class="text-3xl sm:text-5xl font-bold leading-tight tracking-tight text-on-primary text-balance">
                        Solusi Perbaikan Smartphone Anda
                    </h1>

                    <p class="text-base leading-relaxed text-primary-soft max-w-prose text-pretty">
                        Tangani kerusakan layar, baterai, pengisian daya, perangkat lunak, hingga mainboard dengan pengerjaan rapi, komponen teruji, dan informasi status servis yang jelas setiap tahapnya.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a
                            href="{{ $waUrl }}"
                            @if ($waIsExternal) target="_blank" rel="noopener noreferrer" @endif
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-surface-card text-primary shadow-md hover:bg-primary-soft transition-colors text-sm font-bold"
                        >
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">chat</span>
                            <span>Konsultasi via WhatsApp</span>
                        </a>
                        <a href="#layanan" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-tertiary text-on-tertiary shadow-md hover:opacity-90 transition-opacity text-sm font-bold">
                            <span>Lihat Layanan</span>
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>

                    <ul class="flex flex-wrap items-center gap-6 pt-2 text-sm text-on-primary">
                        <li class="inline-flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-soft" aria-hidden="true">check_circle</span>
                            <span>Diagnosa Terlebih Dahulu</span>
                        </li>
                        <li class="inline-flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-soft" aria-hidden="true">check_circle</span>
                            <span>Garansi Servis</span>
                        </li>
                        <li class="inline-flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-soft" aria-hidden="true">check_circle</span>
                            <span>Proses Transparan</span>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-md">
                        <div class="bg-primary-soft p-3 blob-frame shadow-lg">
                            <img
                                src="https://lh3.googleusercontent.com/gps-cs-s/ANWiy9QWTh_tqVvsBL14SGGeQ19JMDd4pDKEwZ33rgdBVc8bHYFLUQQWLsWbRxKmgS9g_C4WyaqgdrXCo5ojCUOQO2AjEIVEBpSU2Z0ki72Woes0ue96IN0CtGKLna0JrIwOjXP4G2iPnQ=s1360-w1360-h1020-rw"
                                alt="Teknisi HidayahService sedang melakukan perbaikan smartphone secara presisi"
                                class="w-full aspect-square object-cover blob-frame"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. CEK STATUS SERVIS CEPAT --}}
        <section id="cek-status" class="relative z-10 -mt-12 px-6">
            <div class="max-w-4xl mx-auto bg-surface-card rounded-2xl shadow-md border border-outline-variant p-8">
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <h2 class="text-xl font-bold text-on-surface-card">Cek Status Servis Cepat</h2>
                        <p class="text-sm text-on-surface-variant">Masukkan kode servis dari nota penerimaan untuk memantau tahap pengerjaan perangkat Anda tanpa perlu masuk akun.</p>
                    </div>

                    <form method="GET" action="{{ route('tracking.index') }}#cek-status" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-4">
                        <label for="kode_service" class="flex flex-col gap-1.5 flex-1">
                            <span class="text-xs font-bold text-on-surface">Kode Service</span>
                            <input
                                id="kode_service"
                                name="kode_service"
                                type="text"
                                value="{{ $kodeService }}"
                                required
                                placeholder="Contoh: SRV-8K4M9P2X"
                                class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-mono text-sm uppercase text-on-surface placeholder:font-sans placeholder:normal-case placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary-soft focus:outline-none"
                            >
                        </label>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-primary text-on-primary shadow-sm hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors text-sm font-bold">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">search</span>
                            <span>Cek Status</span>
                        </button>
                    </form>

                    @if ($searched && $kodeService === '')
                        <div role="alert" class="rounded-xl bg-error-container px-4 py-3 flex items-center gap-2.5 text-on-error-container">
                            <span class="material-symbols-outlined text-error shrink-0" aria-hidden="true">error</span>
                            <p class="text-sm font-semibold">Kode service wajib diisi terlebih dahulu.</p>
                        </div>
                    @elseif ($searched && $hasil !== null)
                        @php
                            $tahap = $hasil['tahap'];
                            $badgeVariant = match ($tahap) {
                                \App\Enums\TahapServis::Selesai => 'success',
                                \App\Enums\TahapServis::Batal => 'error',
                                \App\Enums\TahapServis::Persetujuan => 'warning',
                                \App\Enums\TahapServis::Qc, \App\Enums\TahapServis::Penyerahan => 'secondary',
                                default => 'info',
                            };
                        @endphp
                        <div aria-live="polite" class="rounded-xl bg-primary-soft px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex flex-col gap-1">
                                <p class="text-xs font-bold text-on-primary-soft">Kode Service: <span class="font-mono text-sm tabular-nums">{{ $hasil['kode_service'] }}</span></p>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-on-primary-soft">Tahap:</span>
                                    <x-status-badge :variant="$badgeVariant" icon="info" :label="$tahap->label()" />
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-primary text-2xl" aria-hidden="true">qr_code_scanner</span>
                        </div>
                    @elseif ($searched)
                        <div role="alert" aria-live="polite" class="rounded-xl bg-error-container px-4 py-3 flex items-start gap-2.5 text-on-error-container">
                            <span class="material-symbols-outlined text-error shrink-0 mt-0.5" aria-hidden="true">search_off</span>
                            <div class="flex flex-col gap-0.5">
                                <p class="text-sm font-bold">Kode service tidak ditemukan</p>
                                <p class="text-xs">Pastikan kode yang Anda masukkan sesuai dengan struk penerimaan unit, lalu coba periksa kembali.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- 3. PROFIL --}}
        <section id="profil" class="py-16">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 flex flex-col gap-4">
                    <h2 class="text-3xl font-bold text-on-surface tracking-tight">Tentang HidayahService</h2>
                    <p class="text-base leading-relaxed text-on-surface-variant max-w-prose text-pretty">
                        HidayahService hadir sebagai pusat perbaikan smartphone yang mengutamakan kejujuran diagnosa dan ketelitian pengerjaan. Setiap perangkat yang masuk diperiksa secara menyeluruh untuk menemukan sumber masalah secara akurat.
                    </p>
                    <p class="text-base leading-relaxed text-on-surface-variant max-w-prose text-pretty">
                        Kami memastikan Anda menerima penjelasan kondisi perangkat serta perkiraan biaya terlebih dahulu sebelum teknisi memulai tindakan perbaikan. Dengan sistem pelacakan kode servis, Anda selalu mengetahui perkembangan pengerjaan tanpa perlu menebak.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-surface-card rounded-2xl shadow-sm border border-outline-variant p-8 grid grid-cols-1 gap-6">
                        <div class="flex items-center justify-between gap-4 pb-4 border-b border-outline-variant">
                            <div>
                                <p class="text-2xl font-bold text-primary tabular-nums">12.500+</p>
                                <p class="text-sm text-on-surface-variant">Perangkat berhasil diperbaiki</p>
                            </div>
                            <span class="w-12 h-12 rounded-xl bg-primary-soft text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-2xl" aria-hidden="true">smartphone</span>
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4 pb-4 border-b border-outline-variant">
                            <div>
                                <p class="text-2xl font-bold text-primary tabular-nums">98%</p>
                                <p class="text-sm text-on-surface-variant">Tingkat kepuasan pelanggan</p>
                            </div>
                            <span class="w-12 h-12 rounded-xl bg-primary-soft text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-2xl" aria-hidden="true">verified_user</span>
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-2xl font-bold text-tertiary tabular-nums">90 Hari</p>
                                <p class="text-sm text-on-surface-variant">Garansi layanan perbaikan</p>
                            </div>
                            <span class="w-12 h-12 rounded-xl bg-tertiary-container text-tertiary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-2xl" aria-hidden="true">workspace_premium</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. KEUNGGULAN (GRID 4x2, BERNOMOR 01-08) --}}
        @php
            $keunggulans = [
                ['no' => '01', 'icon' => 'search', 'title' => 'Diagnosa Sebelum Perbaikan', 'desc' => 'Pengecekan menyeluruh untuk memastikan penyebab kerusakan sebelum tindakan dimulai.'],
                ['no' => '02', 'icon' => 'verified_user', 'title' => 'Garansi Servis', 'desc' => 'Setiap layanan disertai garansi resmi toko untuk ketenangan Anda setelah selesai.'],
                ['no' => '03', 'icon' => 'engineering', 'title' => 'Teknisi Berpengalaman', 'desc' => 'Ditangani teknisi terlatih untuk perbaikan perangkat lunak hingga komponen halus.'],
                ['no' => '04', 'icon' => 'qr_code_scanner', 'title' => 'Tracking Status Online', 'desc' => 'Pantau tahap pengerjaan perangkat secara daring kapan saja menggunakan kode servis.'],
                ['no' => '05', 'icon' => 'visibility', 'title' => 'Harga Transparan', 'desc' => 'Rincian estimasi biaya disampaikan di awal tanpa tambahan tersembunyi.'],
                ['no' => '06', 'icon' => 'handshake', 'title' => 'Persetujuan Sebelum Perbaikan', 'desc' => 'Perbaikan dijalankan setelah Anda menyetujui hasil diagnosa dan estimasi biaya.'],
                ['no' => '07', 'icon' => 'workspace_premium', 'title' => 'Sparepart Berkualitas', 'desc' => 'Menggunakan komponen pengganti pilihan yang diuji sebelum dipasang.'],
                ['no' => '08', 'icon' => 'payments', 'title' => 'Pembayaran Jelas', 'desc' => 'Pelunasan dilakukan setelah perangkat selesai diuji bersama dengan nota resmi.'],
            ];
        @endphp
        <section id="keunggulan" class="py-16 bg-surface-variant">
            <div class="max-w-7xl mx-auto px-6 flex flex-col gap-8">
                <div class="text-center max-w-2xl mx-auto flex flex-col gap-2">
                    <h2 class="text-3xl font-bold text-on-surface tracking-tight">Kenapa Memilih Kami?</h2>
                    <p class="text-base text-on-surface-variant">Delapan standar layanan yang menjaga keamanan data, kejelasan biaya, dan ketahanan hasil perbaikan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                    @foreach ($keunggulans as $item)
                        <article class="h-full bg-surface-card rounded-2xl p-6 shadow-sm border border-outline-variant flex flex-col gap-4">
                            <header class="flex items-center justify-between">
                                <span class="w-11 h-11 rounded-xl bg-primary-soft text-primary flex items-center justify-center">
                                    <span class="material-symbols-outlined" aria-hidden="true">{{ $item['icon'] }}</span>
                                </span>
                                <span class="text-xs font-bold text-secondary tabular-nums">{{ $item['no'] }}</span>
                            </header>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-sm font-bold text-on-surface-card">{{ $item['title'] }}</h3>
                                <p class="text-sm text-on-surface-variant text-balance">{{ $item['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 5. LAYANAN --}}
        @php
            $layanans = [
                ['icon' => 'smartphone', 'title' => 'Ganti LCD & Touchscreen', 'desc' => 'Penanganan layar retak, bergaris, blank, atau sentuhan tidak responsif dengan pemasangan presisi.'],
                ['icon' => 'battery_charging_full', 'title' => 'Ganti Baterai', 'desc' => 'Mengatasi baterai boros, kembung, atau mati mendadak dengan sel baterai berkapasitas stabil.'],
                ['icon' => 'usb', 'title' => 'Konektor Charger', 'desc' => 'Perbaikan port pengisian daya yang longgar, tidak mengisi, atau gagal terhubung.'],
                ['icon' => 'terminal', 'title' => 'Perbaikan Software', 'desc' => 'Mengatasi bootloop, sistem lambat, pembaruan gagal, dan pemulihan sistem Android maupun iOS.'],
                ['icon' => 'memory', 'title' => 'Servis Mainboard', 'desc' => 'Penanganan mati total, korsleting cairan, masalah IC daya, sinyal, serta komponen papan utama.'],
            ];
        @endphp
        <section id="layanan" class="py-16">
            <div class="max-w-7xl mx-auto px-6 flex flex-col gap-8">
                <div class="text-center max-w-2xl mx-auto flex flex-col gap-2">
                    <h2 class="text-3xl font-bold text-on-surface tracking-tight">Layanan Perbaikan Kami</h2>
                    <p class="text-base text-on-surface-variant">Penanganan kerusakan perangkat keras maupun perangkat lunak untuk mengembalikan performa smartphone Anda.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                    @foreach ($layanans as $layanan)
                        <article class="h-full bg-surface-card rounded-2xl p-6 shadow-sm border border-outline-variant flex flex-col justify-between gap-4">
                            <div class="flex flex-col gap-4">
                                <span class="w-12 h-12 rounded-xl bg-primary-soft text-primary flex items-center justify-center">
                                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">{{ $layanan['icon'] }}</span>
                                </span>
                                <div class="flex flex-col gap-1">
                                    <h3 class="text-lg font-bold text-on-surface-card">{{ $layanan['title'] }}</h3>
                                    <p class="text-sm text-on-surface-variant text-balance">{{ $layanan['desc'] }}</p>
                                </div>
                            </div>
                            <footer class="pt-3 border-t border-outline-variant">
                                <a
                                    href="{{ $waUrl }}"
                                    @if ($waIsExternal) target="_blank" rel="noopener noreferrer" @endif
                                    class="inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:underline"
                                >
                                    <span>Konsultasi Layanan</span>
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                                </a>
                            </footer>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 6. BRAND (DINAMIS DARI MERK ANDROID & IOS AKTIF) --}}
        <section id="brand" class="py-16 bg-surface-variant">
            <div class="max-w-7xl mx-auto px-6 flex flex-col gap-8">
                <div class="text-center max-w-2xl mx-auto flex flex-col gap-2">
                    <h2 class="text-3xl font-bold text-on-surface tracking-tight">Brand Smartphone yang Kami Layani</h2>
                    <p class="text-base text-on-surface-variant">Mendukung perbaikan berbagai merek perangkat berbasis Android dan iOS yang terdaftar di workshop kami.</p>
                </div>

                @if ($merks->isEmpty())
                    <p class="text-center text-sm text-on-surface-variant">Daftar brand smartphone belum tersedia.</p>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        @foreach ($merks as $merk)
                            <div class="bg-surface-card rounded-xl p-6 shadow-sm border border-outline-variant flex items-center justify-center text-center">
                                <span class="text-base font-bold text-on-surface-card">{{ $merk->nama }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- 7. FAQ (DINAMIS DARI PENGATURAN LANDING PAGE ADMIN) --}}
        <section id="faq" class="py-16">
            <div class="max-w-7xl mx-auto px-6 flex flex-col gap-8">
                <div class="text-center max-w-2xl mx-auto flex flex-col gap-2">
                    <h2 class="text-3xl font-bold text-on-surface tracking-tight">Pertanyaan Seputar Servis</h2>
                    <p class="text-base text-on-surface-variant">Informasi singkat mengenai proses pengecekan, estimasi waktu, dan garansi layanan.</p>
                </div>

                @if ($faqs->isEmpty())
                    <p class="text-center text-sm text-on-surface-variant">Belum ada pertanyaan seputar servis yang ditambahkan.</p>
                @else
                    @php
                        $faqColumns = $faqs->split(2);
                    @endphp
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                        @foreach ($faqColumns as $column)
                            <div class="flex flex-col gap-4">
                                @foreach ($column as $faq)
                                    <details class="group bg-surface-card rounded-xl border border-outline-variant shadow-sm">
                                        <summary class="flex items-center justify-between gap-4 p-4 cursor-pointer list-none select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-xl">
                                            <span class="text-base font-bold text-on-surface-card">{{ $faq->pertanyaan }}</span>
                                            <span class="material-symbols-outlined text-primary shrink-0 transition-transform group-open:rotate-45" aria-hidden="true">add</span>
                                        </summary>
                                        <div class="px-4 pb-4 pt-2 border-t border-outline-variant">
                                            <p class="text-sm text-on-surface-variant whitespace-pre-line">{{ $faq->jawaban }}</p>
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="flex justify-center">
                    <a href="#kontak" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-surface-card text-primary border border-outline-variant hover:bg-primary-soft transition-colors text-sm font-bold">
                        <span>Hubungi Kami untuk Pertanyaan Lainnya</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- 8. KONTAK, ALAMAT WORKSHOP, & WAKTU OPERASIONAL (DINAMIS DARI ADMIN) --}}
        <section id="kontak" class="py-16 bg-surface-variant">
            <div class="max-w-7xl mx-auto px-6 flex flex-col gap-8">
                <div class="text-center max-w-2xl mx-auto flex flex-col gap-2">
                    <h2 class="text-3xl font-bold text-on-surface tracking-tight">Hubungi &amp; Kunjungi Kami</h2>
                    <p class="text-base text-on-surface-variant">Datang langsung ke workshop kami atau hubungi tim layanan pelanggan untuk konsultasi cepat.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                    <div class="lg:col-span-7 bg-surface-card rounded-2xl overflow-hidden shadow-sm border border-outline-variant">
                        <img
                            src="https://lh3.googleusercontent.com/gps-cs-s/ANWiy9RRByFGRy7e7gjHRQUoEYpnTDA_R2U-w4rGZ_-v4WO29njxcN3ODPBCv76M-hop1PpBho4KrNzuj7N8tZABpkJmD0aeJrz06AsnywDcJgNNPZUTem3-Osbr6SXEbsbcCPhDe_HGiX08xPJj=s1360-w1360-h1020-rw"
                            alt="Peta lokasi workshop HidayahService"
                            class="w-full h-full min-h-80 object-cover"
                        >
                    </div>

                    <div class="lg:col-span-5 bg-surface-card rounded-2xl shadow-sm border border-outline-variant border-l-4 border-l-primary p-8 flex flex-col justify-center gap-6">
                        <div class="flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-primary-soft text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
                            </span>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-base font-bold text-on-surface-card">Alamat Workshop</h3>
                                <p class="text-sm text-on-surface-variant whitespace-pre-line">
                                    {{ filled($landing?->alamat_workshop) ? $landing->alamat_workshop : 'Alamat workshop belum diatur.' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-primary-soft text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined" aria-hidden="true">call</span>
                            </span>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-base font-bold text-on-surface-card">Nomor Telepon &amp; WhatsApp</h3>
                                <p class="text-sm text-on-surface-variant tabular-nums">
                                    {{ filled($landing?->nomor_telepon) ? $landing->nomor_telepon : 'Nomor telepon belum diatur.' }}
                                </p>
                                @if ($waIsExternal)
                                    <a href="{{ $landing->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-whatsapp hover:underline">
                                        Chat WhatsApp Sekarang →
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-primary-soft text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
                            </span>
                            <div class="flex flex-col gap-1">
                                <h3 class="text-base font-bold text-on-surface-card">Waktu Operasional</h3>
                                @if ($hasOperasional)
                                    <p class="text-sm text-on-surface-variant">
                                        {{ $landing->hari_buka }} – {{ $landing->hari_tutup }}: {{ $landing->jam_buka }} – {{ $landing->jam_tutup }} WIB
                                    </p>
                                @else
                                    <p class="text-sm text-on-surface-variant">Waktu operasional belum diatur.</p>
                                @endif
                            </div>
                        </div>

                        @if ($igIsExternal || $tiktokIsExternal)
                            <div class="flex items-start gap-4 pt-2 border-t border-outline-variant">
                                <span class="w-11 h-11 rounded-xl bg-primary-soft text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined" aria-hidden="true">share</span>
                                </span>
                                <div class="flex flex-col gap-1.5">
                                    <h3 class="text-base font-bold text-on-surface-card">Media Sosial</h3>
                                    <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                                        @if ($igIsExternal)
                                            <a href="{{ $landing->instagram_url }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline">Instagram</a>
                                        @endif
                                        @if ($tiktokIsExternal)
                                            <a href="{{ $landing->tiktok_url }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline">TikTok</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- 9. FOOTER GELAP --}}
    <footer class="bg-secondary-dark text-on-secondary-dark py-8 pb-24">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex flex-col items-center md:items-start gap-1">
                <span class="text-lg font-bold text-on-secondary-dark">HidayahService</span>
                <p class="text-xs text-secondary-container">Layanan Perbaikan Smartphone Terpercaya &amp; Transparan</p>
            </div>

            <nav aria-label="Navigasi footer" class="flex flex-wrap items-center justify-center gap-6 text-sm">
                <a href="#beranda" class="text-secondary-container hover:text-on-secondary-dark">Beranda</a>
                <a href="#profil" class="text-secondary-container hover:text-on-secondary-dark">Profil</a>
                <a href="#keunggulan" class="text-secondary-container hover:text-on-secondary-dark">Keunggulan</a>
                <a href="#layanan" class="text-secondary-container hover:text-on-secondary-dark">Layanan</a>
                <a href="#brand" class="text-secondary-container hover:text-on-secondary-dark">Brand</a>
                <a href="#faq" class="text-secondary-container hover:text-on-secondary-dark">FAQ</a>
                <a href="#kontak" class="text-secondary-container hover:text-on-secondary-dark">Kontak</a>
            </nav>

            <p class="text-xs text-secondary-container">© {{ date('Y') }} HidayahService. Hak cipta dilindungi.</p>
        </div>
    </footer>

    {{-- ELEMEN MELAYANG: Kiri bawah WhatsApp --}}
    <a
        href="{{ $waUrl }}"
        @if ($waIsExternal) target="_blank" rel="noopener noreferrer" @endif
        class="fixed bottom-5 left-5 z-50 inline-flex items-center gap-2.5 px-5 py-3 rounded-full bg-whatsapp text-on-whatsapp shadow-lg hover:opacity-95 transition-opacity text-sm font-bold"
    >
        <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.08c-.24.68-1.42 1.31-1.97 1.39-.51.07-1.15.11-1.85-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.59-.38.79-.38.2 0 .4 0 .57.01.18.01.43-.07.67.51.24.59.84 2.04.91 2.19.07.15.12.32.02.52-.1.2-.15.32-.3.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.72.81 2.01.96.3.15.49.22.56.34.07.12.07.71-.17 1.39z"></path>
        </svg>
        <span>Klik di sini untuk konsultasi</span>
    </a>

    {{-- ELEMEN MELAYANG: Kanan tengah TikTok, Instagram, WhatsApp --}}
    <aside aria-label="Media sosial HidayahService" class="fixed right-4 top-1/2 -translate-y-1/2 z-40 flex flex-col gap-2">
        <a
            href="{{ $tiktokUrl }}"
            @if ($tiktokIsExternal) target="_blank" rel="noopener noreferrer" @endif
            aria-label="TikTok HidayahService"
            class="w-10 h-10 rounded-xl bg-surface-card border-2 border-primary text-primary shadow-sm flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors"
        >
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"></path></svg>
        </a>
        <a
            href="{{ $igUrl }}"
            @if ($igIsExternal) target="_blank" rel="noopener noreferrer" @endif
            aria-label="Instagram HidayahService"
            class="w-10 h-10 rounded-xl bg-surface-card border-2 border-primary text-primary shadow-sm flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors"
        >
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6zm9.65 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"></path></svg>
        </a>
        <a
            href="{{ $waUrl }}"
            @if ($waIsExternal) target="_blank" rel="noopener noreferrer" @endif
            aria-label="WhatsApp HidayahService"
            class="w-10 h-10 rounded-xl bg-surface-card border-2 border-primary text-primary shadow-sm flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors"
        >
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.08c-.24.68-1.42 1.31-1.97 1.39-.51.07-1.15.11-1.85-.11-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.59-.38.79-.38.2 0 .4 0 .57.01.18.01.43-.07.67.51.24.59.84 2.04.91 2.19.07.15.12.32.02.52-.1.2-.15.32-.3.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.72.81 2.01.96.3.15.49.22.56.34.07.12.07.71-.17 1.39z"></path></svg>
        </a>
    </aside>

    {{-- ELEMEN MELAYANG: Kanan bawah kembali ke atas --}}
    <a href="#beranda" aria-label="Kembali ke atas" class="fixed bottom-5 right-5 z-50 inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-tertiary text-on-tertiary shadow-lg hover:opacity-90 transition-opacity text-xs font-bold">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_upward</span>
        <span>kembali ke atas</span>
    </a>
</body>
</html>
