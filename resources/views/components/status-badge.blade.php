@props([
    'variant' => 'info',
    'icon' => 'info',
    'label' => '',
])

@php
    $classes = match ($variant) {
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'error' => 'bg-error-container text-on-error-container',
        'secondary' => 'bg-secondary-container text-on-secondary-container',
        default => 'bg-info-container text-on-info-container',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {$classes}"]) }} role="status">
    <span class="material-symbols-outlined text-sm" aria-hidden="true">{{ $icon }}</span>
    <span>{{ $label ?: $slot }}</span>
</span>
