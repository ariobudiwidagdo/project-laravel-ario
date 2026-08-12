<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Support\Str;

final class StoreUmkmRequest extends AbstractUmkmRequest
{
    public function rules(): array
    {
        return parent::getCommonRules();
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        if (empty($this->slug) && $this->filled('name')) {
            $this->merge([
                'slug' => Str::slug($this->name) . '-' . Str::random(5),
            ]);
        }
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama UMKM',
            'category_id' => 'Kategori',
            'description' => 'Deskripsi',
            'owner_name' => 'Nama Pemilik',
            'address' => 'Alamat',
            'district' => 'Kecamatan',
            'city' => 'Kabupaten/Kota',
        ];
    }
}
