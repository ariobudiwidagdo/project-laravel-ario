@props(['href' => '#'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'block w-full px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-ink-900 transition']) }} role="menuitem">
    {{ $slot }}
</a>
