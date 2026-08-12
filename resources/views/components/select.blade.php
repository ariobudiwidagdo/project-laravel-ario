@props(['label' => null, 'required' => false, 'options' => [], 'placeholder' => 'Pilih...', 'hint' => null])

<x-form-group :label="$label" :required="$required" :hint="$hint" :error="$errors->first($attributes->get('name'))">
    <select
        {{ $attributes->class(['input-base appearance-none bg-white cursor-pointer pr-10 bg-no-repeat bg-[position:right_1rem_center]', 'ring-red-500 !ring-2 focus:!ring-red-500' => $errors->has($attributes->get('name'))]) }}
        style="background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 20 20%22 fill=%22%2364748b%22><path fill-rule=%22evenodd%22 d=%22M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z%22 clip-rule=%22evenodd%22/></svg>'); background-size: 1.25rem;"
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected(old($attributes->get('name'), $attributes->get('value')) == $value)>{{ $text }}</option>
        @endforeach
    </select>
</x-form-group>
