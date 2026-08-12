<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class StoreTourismRequest extends AbstractTourismRequest
{
    public function rules(): array
    {
        return parent::getCommonRules();
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama Destinasi',
            'category_id' => 'Kategori',
            'type' => 'Jenis Wisata',
            'address' => 'Alamat',
            'ticket_price' => 'Harga Tiket',
            'opening_hours' => 'Jam Buka',
        ];
    }
}
