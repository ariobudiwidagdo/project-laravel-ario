@props([
    'label' => '',
    'hint' => null,
])

<div class="flex items-start gap-3">
    <input
        type="checkbox"
        {{ $attributes->class([
            'mt-1 w-5 h-5 rounded-lg border-slate-300 text-brand-600 focus:ring-brand-500 cursor-pointer shrink-0',
            'ring-red-500' => $errors->has($attributes->get('name')),
        ]) }}
    />
    <div>
        @if($label)
            <label class="text-sm font-medium text-ink-800 cursor-pointer select-none">{{ $label }}</label>
        @endif
        @if($hint)
            <p class="text-xs text-slate-500 mt-0.5">{{ $hint }}</p>
        @endif
        @error($attributes->get('name'))
            <p class="text-xs font-semibold text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
