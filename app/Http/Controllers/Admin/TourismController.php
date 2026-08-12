<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTourismRequest;
use App\Http\Requests\UpdateTourismRequest;
use App\Models\Category;
use App\Models\Tourism;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class TourismController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Tourism::class);
    }

    public function index(Request $request): View
    {
        $query = Tourism::with(['category:id,name,slug', 'author:id,name']);

        if ($search = $request->get('q')) {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like): void {
                $q->where('name', 'like', $like)
                    ->orWhere('district', 'like', $like);
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $tourism = $query->latest()->paginate(15)->withQueryString();

        $statusFilters = [
            '' => 'Semua',
            Tourism::STATUS_DRAFT => 'Draft',
            Tourism::STATUS_ACTIVE => 'Aktif',
            Tourism::STATUS_CLOSED => 'Ditutup',
        ];

        return view('admin.tourism.index', compact('tourism', 'statusFilters'));
    }

    public function create(): View
    {
        $tourism = new Tourism();
        $tourism->type = Tourism::TYPE_NATURE;
        $categories = Category::ofType(Category::TYPE_TOURISM)->ordered()->pluck('name', 'id');
        $typeOptions = [
            Tourism::TYPE_NATURE => '🌿 Alam',
            Tourism::TYPE_CULTURE => '🎭 Budaya',
            Tourism::TYPE_CULINARY => '🍜 Kuliner',
            Tourism::TYPE_HISTORY => '🏛️ Sejarah',
            Tourism::TYPE_RELIGION => '🕌 Religi',
            Tourism::TYPE_MANMADE => '🎡 Buatan',
        ];

        return view('admin.tourism.create-edit', compact('tourism', 'categories', 'typeOptions'));
    }

    public function store(StoreTourismRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']) . '-' . \Illuminate\Support\Str::random(5);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('tourism/thumbnails', 'public');
        }

        Tourism::create($data);

        return to_route('admin.pariwisata.index')
            ->with('flash.banner', 'Destinasi wisata berhasil ditambahkan!')
            ->with('flash.bannerStyle', 'success');
    }

    public function edit(Tourism $tourism): View
    {
        $categories = Category::ofType(Category::TYPE_TOURISM)->ordered()->pluck('name', 'id');
        $typeOptions = [
            Tourism::TYPE_NATURE => '🌿 Alam',
            Tourism::TYPE_CULTURE => '🎭 Budaya',
            Tourism::TYPE_CULINARY => '🍜 Kuliner',
            Tourism::TYPE_HISTORY => '🏛️ Sejarah',
            Tourism::TYPE_RELIGION => '🕌 Religi',
            Tourism::TYPE_MANMADE => '🎡 Buatan',
        ];

        return view('admin.tourism.create-edit', compact('tourism', 'categories', 'typeOptions'));
    }

    public function update(UpdateTourismRequest $request, Tourism $tourism): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($tourism->thumbnail && \Storage::disk('public')->exists($tourism->thumbnail)) {
                \Storage::disk('public')->delete($tourism->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('tourism/thumbnails', 'public');
        }

        $tourism->update($data);

        return to_route('admin.pariwisata.index')
            ->with('flash.banner', 'Destinasi wisata berhasil diperbarui!')
            ->with('flash.bannerStyle', 'success');
    }

    public function destroy(Tourism $tourism): RedirectResponse
    {
        $tourism->delete();

        return to_route('admin.pariwisata.index')
            ->with('flash.banner', 'Destinasi wisata berhasil dihapus!')
            ->with('flash.bannerStyle', 'danger');
    }

    public function toggleFeatured(Tourism $tourism): RedirectResponse
    {
        $this->authorize('feature', $tourism);

        $tourism->update([
            'is_featured' => ! $tourism->is_featured,
        ]);

        return back()
            ->with('flash.banner', $tourism->is_featured ? 'Ditandai unggulan!' : 'Dihapus dari unggulan')
            ->with('flash.bannerStyle', 'success');
    }
}
