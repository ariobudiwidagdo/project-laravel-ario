<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class StoreCategoryRequest extends AbstractCategoryRequest
{
    public function rules(): array
    {
        return array_merge(parent::getCommonRules(), [
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash', 'unique:categories,slug'],
        ]);
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama Kategori',
            'type' => 'Tipe Kategori',
            'is_featured' => 'Unggulan',
            'sort_order' => 'Urutan',
        ];
    }
}
