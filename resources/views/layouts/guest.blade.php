@props([
    'title' => config('app.name', 'HidayahService'),
])

<x-public-layout :title="$title">
    <x-slot name="topLeft">
        <a href="{{ route('tracking.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-container transition-colors duration-120">
            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
            <span>Tracking Cepat</span>
        </a>
    </x-slot>

    <x-slot name="topRight">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-base" aria-hidden="true">smartphone</span>
            </span>
            <span class="text-base font-semibold text-on-surface">HidayahService</span>
        </div>
    </x-slot>

    <div class="w-full rounded-xl bg-white border border-outline-variant p-6 shadow-sm">
        {{ $slot }}
    </div>
</x-public-layout>
