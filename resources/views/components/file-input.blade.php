@props(['label' => null, 'required' => false, 'hint' => null])

<x-form-group :label="$label" :required="$required" :hint="$hint" :error="$errors->first($attributes->get('name'))">
    <label class="relative inline-flex items-start cursor-pointer gap-3 rounded-xl p-3 ring-1 ring-inset ring-slate-200 hover:ring-slate-300 bg-slate-50 transition">
        <input type="file" {{ $attributes->class(['sr-only peer']) }}>
        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-white shadow-sm ring-1 ring-slate-200 flex items-center justify-center text-xl peer-hover:bg-brand-50 transition">
            📎
        </div>
        <div class="flex-1 min-w-0">
            <div class="text-sm font-semibold text-ink-800">
                {{ $label ?? 'Pilih File' }}
            </div>
            <div class="text-xs text-slate-500 mt-0.5">
                <span class="peer-[:has(:checked)]:hidden">Klik atau seret file ke sini</span>
                <span class="hidden peer-[:has(:checked)]:inline text-brand-600 font-semibold">File dipilih ✓</span>
            </div>
        </div>
    </label>
</x-form-group>
