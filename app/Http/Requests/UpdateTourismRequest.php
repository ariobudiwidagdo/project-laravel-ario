<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class UpdateTourismRequest extends AbstractTourismRequest
{
    public function rules(): array
    {
        return parent::getCommonRules();
    }
}
