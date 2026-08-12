@props(['href', 'active' => false])

@php
    $classes = $active
        ? 'text-brand-700 bg-white shadow-sm ring-1 ring-brand-200/80'
        : 'text-ink-700 hover:text-brand-700 hover:bg-white/60';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "px-4 py-2.5 rounded-[14px] text-sm font-bold transition inline-flex items-center gap-1.5 {$classes}"]) }}>
    {{ $slot }}
</a>
