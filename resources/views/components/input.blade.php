@props(['type' => 'text', 'label' => null, 'required' => false, 'hint' => null])

<x-form-group :label="$label" :required="$required" :hint="$hint" :error="$errors->first($attributes->get('name'))">
    <input
        type="{{ $type }}"
        {{ $attributes->class(['input-base', 'ring-red-500 !ring-2 focus:!ring-red-500' => $errors->has($attributes->get('name'))]) }}
    />
</x-form-group>
