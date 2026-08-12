<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $query = Umkm::active()->with(['category:id,name,slug,icon,color']);

        if ($search = $request->get('q')) {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like): void {
                $q->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('district', 'like', $like)
                    ->orWhere('address', 'like', $like);
            });
        }

        if ($categorySlug = $request->get('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($district = $request->get('kecamatan')) {
            $query->where('district', $district);
        }

        if ($sort = $request->get('urut')) {
            $query->when($sort === 'terbaru', fn ($q) => $q->latest())
                ->when($sort === 'terpopuler', fn ($q) => $q->orderByDesc('view_count'))
                ->when($sort === 'tertinggi', fn ($q) => $q->orderByDesc('avg_rating'));
        } else {
            $query->orderByDesc('is_featured')->latest();
        }

        $umkm = $query->paginate(config('site.pagination.default_per_page'))
            ->withQueryString();

        $categories = Category::ofType(Category::TYPE_UMKM)
            ->withCount([
                'umkm' => fn ($q) => $q->active(),
            ])
            ->ordered()
            ->get();

        $districts = Umkm::active()
            ->distinct('district')
            ->whereNotNull('district')
            ->pluck('district')
            ->sort()
            ->values();

        $selectedCategory = $categorySlug
            ? Category::ofType(Category::TYPE_UMKM)->where('slug', $categorySlug)->first()
            : null;

        $seo = seo_meta(
            title: $selectedCategory
                ? "UMKM {$selectedCategory->name}"
                : 'Daftar UMKM Unggulan Kabupaten Kutai Timur',
            description: 'Jelajahi berbagai Usaha Mikro, Kecil, dan Menengah unggulan di Kabupaten Kutai Timur. Dari kuliner, kerajinan tangan, hingga produk kreatif lokal.',
        );

        return view('public.umkm.index', compact(
            'umkm',
            'categories',
            'districts',
            'selectedCategory',
            'seo',
        ));
    }

    public function show(Umkm $umkm): View
    {
        abort_if(! $umkm->isActive(), 404);

        if (! request()->session()->has("viewed_umkm_{$umkm->id}")) {
            $umkm->incrementViewCount();
            request()->session()->put("viewed_umkm_{$umkm->id}", true);
        }

        $umkm->load(['category:id,name,slug,icon,color', 'owner:id,name,avatar,email']);

        $relatedUmkm = Umkm::active()
            ->where('category_id', $umkm->category_id)
            ->where('id', '!=', $umkm->id)
            ->with(['category:id,name,slug,icon,color'])
            ->limit(4)
            ->inRandomOrder()
            ->get();

        $seo = seo_meta(
            title: "{$umkm->name} - UMKM Kotim",
            description: $umkm->short_description ?? truncate_words($umkm->description, 30),
            image: $umkm->thumbnail,
        );

        return view('public.umkm.show', compact(
            'umkm',
            'relatedUmkm',
            'seo',
        ));
    }
}
