<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class AbstractTourismRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function getCommonRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:50'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'type' => ['required', 'string', 'in:alam,budaya,kuliner,sejarah,religi,buatan'],
            'address' => ['required', 'string', 'max:255'],
            'village' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'ticket_price' => ['nullable', 'string', 'max:100'],
            'opening_hours' => ['nullable', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:20'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['nullable', 'string', 'max:100'],
            'activities' => ['nullable', 'array'],
            'activities.*' => ['nullable', 'string', 'max:100'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'status' => ['required', 'string', 'in:draft,active,closed'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }
}
