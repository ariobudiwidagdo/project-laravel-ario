@props([
    'align' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white',
])

@php
    $alignmentClasses = match($align) {
        'left' => 'left-0',
        'top' => 'top-full left-0',
        'top-right' => 'top-full right-0',
        default => 'right-0',
    };
    $widthClasses = match($width) {
        '48' => 'w-48',
        '52' => 'w-52',
        '56' => 'w-56',
        '60' => 'w-60',
        '72' => 'w-72',
        default => 'w-48',
    };
@endphp

<div class="relative" x-data="{ open: false }" @click.away="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            class="absolute z-50 mt-2 {{ $alignmentClasses }} {{ $widthClasses }} rounded-2xl shadow-2xl shadow-slate-200/60 ring-1 ring-slate-100"
            style="display: none;"
            @click="open = false">
        <div class="rounded-2xl overflow-hidden {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
