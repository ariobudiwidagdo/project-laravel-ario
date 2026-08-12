<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

final class UpdateCategoryRequest extends AbstractCategoryRequest
{
    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return array_merge(parent::getCommonRules(), [
            'slug' => [
                'nullable',
                'string',
                'max:120',
                'alpha_dash',
                Rule::unique('categories', 'slug')->ignore($categoryId),
            ],
        ]);
    }
}
