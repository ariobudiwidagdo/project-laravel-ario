<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::published()
            ->with(['author:id,name,avatar', 'category:id,name,slug,color']);

        if ($search = $request->get('q')) {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like): void {
                $q->where('title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhere('content', 'like', $like);
            });
        }

        if ($categorySlug = $request->get('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $articles = $query
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::ofType(Category::TYPE_ARTICLE)
            ->withCount([
                'articles' => fn ($q) => $q->published(),
            ])
            ->ordered()
            ->get();

        $popularPosts = Article::popular(5)
            ->select('id', 'title', 'slug', 'thumbnail', 'published_at', 'view_count')
            ->get();

        $tags = Tag::popular(15)->get();

        $seo = seo_meta(
            title: 'Berita & Artikel Terbaru Kabupaten Kutai Timur',
            description: 'Baca berita, artikel, dan informasi terbaru seputar Kabupaten Kutai Timur. UMKM, pariwisata, ekonomi, budaya, dan opini.',
        );

        return view('public.articles.index', compact(
            'articles',
            'categories',
            'popularPosts',
            'tags',
            'seo',
        ));
    }

    public function show(Article $article): View
    {
        abort_if(! $article->isPublished(), 404);

        if (! request()->session()->has("viewed_article_{$article->id}")) {
            $article->incrementViewCount();
            request()->session()->put("viewed_article_{$article->id}", true);
        }

        $article->load([
            'author:id,name,avatar,bio',
            'category:id,name,slug,color',
            'comments' => function ($q): void {
                $q->approved()
                    ->whereNull('parent_id')
                    ->with(['user:id,name,avatar', 'replies' => function ($r): void {
                        $r->approved()->with('user:id,name,avatar');
                    }]);
            },
        ]);

        $relatedArticles = $article->relatedArticles(4)
            ->with(['author:id,name,avatar', 'category:id,name,slug,color'])
            ->get();

        $popularPosts = Article::popular(5)
            ->select('id', 'title', 'slug', 'thumbnail', 'published_at', 'view_count')
            ->get();

        $seo = seo_meta(
            title: $article->meta_title ?? $article->title,
            description: $article->meta_description ?? $article->excerpt,
            keywords: $article->meta_keywords,
            image: $article->thumbnail,
        );

        return view('public.articles.show', compact(
            'article',
            'relatedArticles',
            'popularPosts',
            'seo',
        ));
    }
}
