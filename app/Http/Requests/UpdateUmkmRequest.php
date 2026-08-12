<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class UpdateUmkmRequest extends AbstractUmkmRequest
{
    public function rules(): array
    {
        return parent::getCommonRules();
    }
}
