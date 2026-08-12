<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UmkmController as AdminUmkm;
use App\Http\Controllers\Admin\TourismController as AdminTourism;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\ArticleController as AdminArticle;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\UmkmController;
use App\Http\Controllers\Public\TourismController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm.index');
Route::get('/umkm/{umkm:slug}', [UmkmController::class, 'show'])->name('umkm.show');

Route::get('/pariwisata', [TourismController::class, 'index'])->name('tourism.index');
Route::get('/pariwisata/{tourism:slug}', [TourismController::class, 'show'])->name('tourism.show');

Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/cari', [SearchController::class, 'index'])->name('search');

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin,editor'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::resource('kategori', AdminCategory::class)->parameters([
        'kategori' => 'category',
    ]);

    Route::resource('umkm', AdminUmkm::class);

    Route::resource('pariwisata', AdminTourism::class)->parameters([
        'pariwisata' => 'tourism',
    ]);

    Route::resource('berita', AdminArticle::class)->parameters([
        'berita' => 'article',
    ]);
});

require __DIR__.'/auth.php';
