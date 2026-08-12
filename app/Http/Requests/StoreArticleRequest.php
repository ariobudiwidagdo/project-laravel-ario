<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class StoreArticleRequest extends AbstractArticleRequest
{
    public function rules(): array
    {
        return parent::getCommonRules();
    }

    public function attributes(): array
    {
        return [
            'title' => 'Judul Berita',
            'category_id' => 'Kategori',
            'excerpt' => 'Ringkasan',
            'content' => 'Isi Berita',
            'published_at' => 'Tanggal Terbit',
        ];
    }
}
