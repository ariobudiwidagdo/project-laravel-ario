<?php

declare(strict_types=1);

use App\Http\Controllers\Api\UmkmController as ApiUmkm;
use App\Http\Controllers\Api\TourismController as ApiTourism;
use App\Http\Controllers\Api\ArticleController as ApiArticle;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function (): void {
    Route::get('/umkm', [ApiUmkm::class, 'index']);
    Route::get('/umkm/{umkm:slug}', [ApiUmkm::class, 'show']);

    Route::get('/pariwisata', [ApiTourism::class, 'index']);
    Route::get('/pariwisata/{tourism:slug}', [ApiTourism::class, 'show']);

    Route::get('/berita', [ApiArticle::class, 'index']);
    Route::get('/berita/{article:slug}', [ApiArticle::class, 'show']);

    Route::get('/stats', function (): array {
        return [
            'umkm_count' => \App\Models\Umkm::active()->count(),
            'tourism_count' => \App\Models\Tourism::active()->count(),
            'article_count' => \App\Models\Article::published()->count(),
            'category_count' => \App\Models\Category::count(),
        ];
    });
});
