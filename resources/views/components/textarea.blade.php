@props(['label' => null, 'required' => false, 'hint' => null, 'rows' => 4])

<x-form-group :label="$label" :required="$required" :hint="$hint" :error="$errors->first($attributes->get('name'))">
    <textarea
        rows="{{ $rows }}"
        {{ $attributes->class(['input-base resize-y', 'ring-red-500 !ring-2 focus:!ring-red-500' => $errors->has($attributes->get('name'))]) }}
    >{{ $slot->isNotEmpty() ? $slot : old($attributes->get('name')) }}</textarea>
</x-form-group>
