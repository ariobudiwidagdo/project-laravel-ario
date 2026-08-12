@props([
    'label' => null,
    'error' => null,
    'required' => false,
    'hint' => null,
])

<div class="space-y-1.5">
    @if ($label)
        <label class="label-base flex items-center gap-1.5">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    <div>
        {{ $slot }}
    </div>
    @if ($hint && !$error)
        <p class="text-xs text-slate-500 mt-1">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="text-xs font-semibold text-red-600 mt-1">{{ $error }}</p>
    @endif
</div>
