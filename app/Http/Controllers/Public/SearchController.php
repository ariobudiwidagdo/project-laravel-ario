<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Tourism;
use App\Models\Umkm;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->get('q', ''));
        $type = $request->get('tipe', 'semua');

        $results = collect();
        $counts = ['semua' => 0, 'umkm' => 0, 'pariwisata' => 0, 'berita' => 0];

        if (! empty($query)) {
            $like = "%{$query}%";

            if (in_array($type, ['semua', 'umkm'], true)) {
                $umkmResults = Umkm::active()
                    ->where(function ($q) use ($like): void {
                        $q->where('name', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhere('district', 'like', $like)
                            ->orWhere('owner_name', 'like', $like);
                    })
                    ->with(['category:id,name,slug,icon,color'])
                    ->take(20)
                    ->get()
                    ->map(fn (Umkm $item) => (object) [
                        'type' => 'umkm',
                        'model' => $item,
                        'title' => $item->name,
                        'url' => route('umkm.show', $item->slug),
                        'description' => truncate_words($item->short_description ?? $item->description, 25),
                        'thumbnail' => $item->thumbnail,
                        'meta' => $item->district,
                        'category' => $item->category,
                        'view_count' => $item->view_count,
                        'rating' => $item->avg_rating,
                    ]);
                $counts['umkm'] = $umkmResults->count();
                $results = $results->merge($umkmResults);
            }

            if (in_array($type, ['semua', 'pariwisata'], true)) {
                $tourismResults = Tourism::active()
                    ->where(function ($q) use ($like): void {
                        $q->where('name', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhere('district', 'like', $like);
                    })
                    ->with(['category:id,name,slug,icon,color'])
                    ->take(20)
                    ->get()
                    ->map(fn (Tourism $item) => (object) [
                        'type' => 'pariwisata',
                        'model' => $item,
                        'title' => $item->name,
                        'url' => route('tourism.show', $item->slug),
                        'description' => truncate_words($item->short_description ?? $item->description, 25),
                        'thumbnail' => $item->thumbnail,
                        'meta' => "{$item->type_label} · {$item->district}",
                        'category' => $item->category,
                        'view_count' => $item->view_count,
                        'rating' => $item->avg_rating,
                    ]);
                $counts['pariwisata'] = $tourismResults->count();
                $results = $results->merge($tourismResults);
            }

            if (in_array($type, ['semua', 'berita'], true)) {
                $articleResults = Article::published()
                    ->where(function ($q) use ($like): void {
                        $q->where('title', 'like', $like)
                            ->orWhere('excerpt', 'like', $like)
                            ->orWhere('content', 'like', $like);
                    })
                    ->with(['author:id,name,avatar', 'category:id,name,slug,color'])
                    ->take(20)
                    ->get()
                    ->map(fn (Article $item) => (object) [
                        'type' => 'berita',
                        'model' => $item,
                        'title' => $item->title,
                        'url' => route('articles.show', $item->slug),
                        'description' => truncate_words($item->excerpt ?? $item->content, 25),
                        'thumbnail' => $item->thumbnail,
                        'meta' => format_date_id($item->published_at),
                        'category' => $item->category,
                        'view_count' => $item->view_count,
                        'author' => $item->author?->name,
                    ]);
                $counts['berita'] = $articleResults->count();
                $results = $results->merge($articleResults);
            }

            $counts['semua'] = $results->count();

            $results = $results->paginate(15);
        } else {
            $results = collect()->paginate(15);
        }

        $seo = seo_meta(
            title: $query ? "Hasil Pencarian: {$query}" : 'Pencarian',
            description: 'Cari UMKM, destinasi pariwisata, dan berita di Portal Kabupaten Kutai Timur.',
        );

        return view('public.search', compact(
            'query',
            'type',
            'results',
            'counts',
            'seo',
        ));
    }
}
