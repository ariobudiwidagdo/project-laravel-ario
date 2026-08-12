<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tourism;
use App\Models\Umkm;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'umkm' => Umkm::active()->count(),
            'tourism' => Tourism::active()->count(),
            'articles' => Article::published()->count(),
            'districts' => Umkm::active()->distinct('district')->count('district'),
        ];

        $featuredUmkm = Umkm::featured()
            ->with(['category:id,name,slug,icon,color'])
            ->limit(6)
            ->get();

        $featuredTourism = Tourism::featured()
            ->with(['category:id,name,slug,icon,color'])
            ->limit(6)
            ->get();

        $featuredArticles = Article::featured()
            ->with(['author:id,name,avatar', 'category:id,name,slug,color'])
            ->limit(4)
            ->get();

        $recentArticles = Article::recent(5)
            ->with(['author:id,name,avatar', 'category:id,name,slug,color'])
            ->get();

        $umkmCategories = Category::ofType(Category::TYPE_UMKM)
            ->featured()
            ->ordered()
            ->limit(6)
            ->get();

        $tourismCategories = Category::ofType(Category::TYPE_TOURISM)
            ->featured()
            ->ordered()
            ->limit(6)
            ->get();

        $seo = seo_meta(
            title: null,
            description: 'Portal informasi UMKM dan pariwisata Kabupaten Kutai Timur. Temukan produk lokal unggulan, destinasi wisata, dan berita terkini di Kotim.',
        );

        return view('public.home', compact(
            'stats',
            'featuredUmkm',
            'featuredTourism',
            'featuredArticles',
            'recentArticles',
            'umkmCategories',
            'tourismCategories',
            'seo',
        ));
    }
}
