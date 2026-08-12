@props(['href', 'active' => false])

@php
    $classes = $active
        ? 'text-brand-700 bg-brand-50/80 border-l-brand-500 ring-1 ring-brand-200/40'
        : 'text-ink-700 hover:bg-white border-l-transparent';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "block px-5 py-3.5 font-bold text-sm border-l-[3px] transition rounded-r-2xl mx-3 my-0.5 {$classes}"]) }}>
    {{ $slot }}
</a>
