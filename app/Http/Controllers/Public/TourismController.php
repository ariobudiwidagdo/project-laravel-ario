<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tourism;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class TourismController extends Controller
{
    public function index(Request $request): View
    {
        $query = Tourism::active()->with(['category:id,name,slug,icon,color']);

        if ($search = $request->get('q')) {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like): void {
                $q->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('district', 'like', $like);
            });
        }

        if ($categorySlug = $request->get('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($type = $request->get('jenis')) {
            $query->ofType($type);
        }

        $query->when($request->get('urut') === 'terpopuler', fn ($q) => $q->orderByDesc('view_count'))
            ->when($request->get('urut') === 'tertinggi', fn ($q) => $q->orderByDesc('avg_rating'))
            ->when(! $request->get('urut'), fn ($q) => $q->orderByDesc('is_featured')->latest());

        $tourism = $query->paginate(config('site.pagination.default_per_page'))
            ->withQueryString();

        $categories = Category::ofType(Category::TYPE_TOURISM)
            ->withCount([
                'tourism' => fn ($q) => $q->active(),
            ])
            ->ordered()
            ->get();

        $typeFilters = [
            Tourism::TYPE_NATURE => ['label' => 'Alam', 'icon' => '🌿'],
            Tourism::TYPE_CULTURE => ['label' => 'Budaya', 'icon' => '🎭'],
            Tourism::TYPE_CULINARY => ['label' => 'Kuliner', 'icon' => '🍜'],
            Tourism::TYPE_HISTORY => ['label' => 'Sejarah', 'icon' => '🏛️'],
            Tourism::TYPE_RELIGION => ['label' => 'Religi', 'icon' => '🕌'],
            Tourism::TYPE_MANMADE => ['label' => 'Buatan', 'icon' => '🎡'],
        ];

        $seo = seo_meta(
            title: 'Daftar Destinasi Pariwisata Kabupaten Kutai Timur',
            description: 'Temukan keindahan pariwisata Kabupaten Kutai Timur. Dari pantai eksotis, air terjun, hingga budaya dan kuliner khas Kalimantan Timur.',
        );

        return view('public.tourism.index', compact(
            'tourism',
            'categories',
            'typeFilters',
            'seo',
        ));
    }

    public function show(Tourism $tourism): View
    {
        abort_if(! $tourism->isActive(), 404);

        if (! request()->session()->has("viewed_tourism_{$tourism->id}")) {
            $tourism->incrementViewCount();
            request()->session()->put("viewed_tourism_{$tourism->id}", true);
        }

        $tourism->load(['category:id,name,slug,icon,color', 'author:id,name,avatar']);

        $relatedTourism = Tourism::active()
            ->where('category_id', $tourism->category_id)
            ->where('id', '!=', $tourism->id)
            ->with(['category:id,name,slug,icon,color'])
            ->limit(4)
            ->inRandomOrder()
            ->get();

        $seo = seo_meta(
            title: "{$tourism->name} - Pariwisata Kotim",
            description: $tourism->short_description ?? truncate_words($tourism->description, 30),
            image: $tourism->thumbnail,
        );

        return view('public.tourism.show', compact(
            'tourism',
            'relatedTourism',
            'seo',
        ));
    }
}
