@props([
    'message' => 'Data Contoh (Sementara) — Tampilan ini menggunakan data contoh sebelum dihubungkan ke backend pada tahap berikutnya.',
])

<div {{ $attributes->merge(['class' => 'flex items-start gap-2.5 rounded-lg border border-warning/30 bg-warning-container px-3.5 py-2.5 text-xs text-on-warning-container']) }} role="note">
    <span class="material-symbols-outlined text-base shrink-0 mt-0.5" aria-hidden="true">science</span>
    <span>{{ $message }}</span>
</div>
