<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class UpdateArticleRequest extends AbstractArticleRequest
{
    public function rules(): array
    {
        return parent::getCommonRules();
    }
}
