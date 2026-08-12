<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Tourism;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Contracts\View\View;

final class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            [
                'label' => 'Total UMKM',
                'value' => Umkm::count(),
                'active' => Umkm::active()->count(),
                'icon' => '🏪',
                'color' => 'from-orange-500 to-amber-500',
                'route' => route('admin.umkm.index'),
            ],
            [
                'label' => 'Pariwisata',
                'value' => Tourism::count(),
                'active' => Tourism::active()->count(),
                'icon' => '✈️',
                'color' => 'from-sky-500 to-blue-600',
                'route' => route('admin.pariwisata.index'),
            ],
            [
                'label' => 'Artikel',
                'value' => Article::count(),
                'active' => Article::published()->count(),
                'icon' => '📰',
                'color' => 'from-emerald-500 to-green-600',
                'route' => route('admin.berita.index'),
            ],
            [
                'label' => 'Komentar',
                'value' => Comment::count(),
                'active' => Comment::approved()->count(),
                'icon' => '💬',
                'color' => 'from-purple-500 to-violet-600',
                'route' => '#',
            ],
        ];

        $topUmkm = Umkm::active()
            ->with(['category:id,name,slug'])
            ->orderByDesc('view_count')
            ->limit(5)
            ->get();

        $topArticles = Article::published()
            ->with(['author:id,name', 'category:id,name,slug'])
            ->orderByDesc('view_count')
            ->limit(5)
            ->get();

        $recentUmkm = Umkm::with(['category:id,name,slug', 'owner:id,name'])
            ->latest()
            ->limit(8)
            ->get();

        $pendingComments = Comment::pending()
            ->with(['article:id,title,slug', 'user:id,name,avatar'])
            ->latest()
            ->limit(6)
            ->get();

        $statusCounts = [
            'umkm' => [
                'draft' => Umkm::where('status', Umkm::STATUS_DRAFT)->count(),
                'active' => Umkm::where('status', Umkm::STATUS_ACTIVE)->count(),
                'suspended' => Umkm::where('status', Umkm::STATUS_SUSPENDED)->count(),
            ],
            'articles' => [
                'draft' => Article::where('status', Article::STATUS_DRAFT)->count(),
                'published' => Article::where('status', Article::STATUS_PUBLISHED)->count(),
                'archived' => Article::where('status', Article::STATUS_ARCHIVED)->count(),
            ],
        ];

        $topContributors = User::withCount([
            'articles' => fn ($q) => $q->published(),
            'umkm',
            'tourism',
        ])
            ->orderByDesc('articles_count')
            ->limit(5)
            ->get(['id', 'name', 'avatar', 'email']);

        $seo = seo_meta('Dashboard Admin');

        return view('admin.dashboard.index', compact(
            'stats',
            'topUmkm',
            'topArticles',
            'recentUmkm',
            'pendingComments',
            'statusCounts',
            'topContributors',
            'seo',
        ));
    }
}
