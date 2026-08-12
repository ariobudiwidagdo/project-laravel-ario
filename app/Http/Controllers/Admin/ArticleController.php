<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ArticleController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Article::class);
    }

    public function index(Request $request): View
    {
        $query = Article::with(['author:id,name', 'category:id,name,slug']);

        if ($search = $request->get('q')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $articles = $query->latest()->paginate(15)->withQueryString();

        $statusFilters = [
            '' => 'Semua',
            Article::STATUS_DRAFT => 'Draft',
            Article::STATUS_PUBLISHED => 'Terbit',
            Article::STATUS_ARCHIVED => 'Arsip',
        ];

        return view('admin.articles.index', compact('articles', 'statusFilters'));
    }

    public function create(): View
    {
        $article = new Article();
        $article->status = Article::STATUS_DRAFT;
        $article->allow_comments = true;
        $categories = Category::ofType(Category::TYPE_ARTICLE)->ordered()->pluck('name', 'id');

        return view('admin.articles.create-edit', compact('article', 'categories'));
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = auth()->id();
        $data['slug'] = \Illuminate\Support\Str::slug($data['title']) . '-' . \Illuminate\Support\Str::random(5);

        if ($data['status'] === Article::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('articles/thumbnails', 'public');
        }

        Article::create($data);

        return to_route('admin.berita.index')
            ->with('flash.banner', 'Berita berhasil ditambahkan!')
            ->with('flash.bannerStyle', 'success');
    }

    public function edit(Article $article): View
    {
        $categories = Category::ofType(Category::TYPE_ARTICLE)->ordered()->pluck('name', 'id');

        return view('admin.articles.create-edit', compact('article', 'categories'));
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();

        if ($data['status'] === Article::STATUS_PUBLISHED && empty($data['published_at']) && ! $article->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail && \Storage::disk('public')->exists($article->thumbnail)) {
                \Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('articles/thumbnails', 'public');
        }

        $article->update($data);

        return to_route('admin.berita.index')
            ->with('flash.banner', 'Berita berhasil diperbarui!')
            ->with('flash.bannerStyle', 'success');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return to_route('admin.berita.index')
            ->with('flash.banner', 'Berita berhasil dihapus!')
            ->with('flash.bannerStyle', 'danger');
    }

    public function publish(Article $article): RedirectResponse
    {
        $this->authorize('publish', $article);

        $article->update([
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => $article->published_at ?? now(),
        ]);

        return back()
            ->with('flash.banner', 'Berita berhasil dipublikasikan!')
            ->with('flash.bannerStyle', 'success');
    }

    public function toggleFeatured(Article $article): RedirectResponse
    {
        $this->authorize('feature', $article);

        $article->update([
            'is_featured' => ! $article->is_featured,
        ]);

        return back()
            ->with('flash.banner', $article->is_featured ? 'Berita unggulan diaktifkan!' : 'Berita unggulan dinonaktifkan')
            ->with('flash.bannerStyle', 'success');
    }
}
