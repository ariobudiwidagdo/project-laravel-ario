<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUmkmRequest;
use App\Http\Requests\UpdateUmkmRequest;
use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class UmkmController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Umkm::class);
    }

    public function index(Request $request): View
    {
        $query = Umkm::with(['category:id,name,slug', 'owner:id,name']);

        if ($search = $request->get('q')) {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like): void {
                $q->where('name', 'like', $like)
                    ->orWhere('owner_name', 'like', $like)
                    ->orWhere('district', 'like', $like);
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $umkm = $query->latest()->paginate(15)->withQueryString();

        $statusFilters = [
            '' => 'Semua',
            Umkm::STATUS_DRAFT => 'Draft',
            Umkm::STATUS_ACTIVE => 'Aktif',
            Umkm::STATUS_SUSPENDED => 'Ditangguhkan',
            Umkm::STATUS_REJECTED => 'Ditolak',
        ];

        return view('admin.umkm.index', compact('umkm', 'statusFilters'));
    }

    public function create(): View
    {
        $umkm = new Umkm();
        $categories = Category::ofType(Category::TYPE_UMKM)->ordered()->pluck('name', 'id');

        return view('admin.umkm.create-edit', compact('umkm', 'categories'));
    }

    public function store(StoreUmkmRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']) . '-' . \Illuminate\Support\Str::random(5);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('umkm/thumbnails', 'public');
        }

        Umkm::create($data);

        return to_route('admin.umkm.index')
            ->with('flash.banner', 'UMKM berhasil ditambahkan!')
            ->with('flash.bannerStyle', 'success');
    }

    public function edit(Umkm $umkm): View
    {
        $categories = Category::ofType(Category::TYPE_UMKM)->ordered()->pluck('name', 'id');

        return view('admin.umkm.create-edit', compact('umkm', 'categories'));
    }

    public function update(UpdateUmkmRequest $request, Umkm $umkm): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($umkm->thumbnail && \Storage::disk('public')->exists($umkm->thumbnail)) {
                \Storage::disk('public')->delete($umkm->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('umkm/thumbnails', 'public');
        }

        $umkm->update($data);

        return to_route('admin.umkm.index')
            ->with('flash.banner', 'UMKM berhasil diperbarui!')
            ->with('flash.bannerStyle', 'success');
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        $umkm->delete();

        return to_route('admin.umkm.index')
            ->with('flash.banner', 'UMKM berhasil dihapus!')
            ->with('flash.bannerStyle', 'danger');
    }

    public function verify(Umkm $umkm): RedirectResponse
    {
        $this->authorize('verify', $umkm);

        $umkm->update([
            'verified_at' => now(),
            'status' => Umkm::STATUS_ACTIVE,
        ]);

        return back()
            ->with('flash.banner', 'UMKM berhasil diverifikasi!')
            ->with('flash.bannerStyle', 'success');
    }

    public function toggleFeatured(Umkm $umkm): RedirectResponse
    {
        $this->authorize('feature', $umkm);

        $umkm->update([
            'is_featured' => ! $umkm->is_featured,
        ]);

        $msg = $umkm->is_featured ? 'UMKM ditandai unggulan!' : 'UMKM dihapus dari unggulan';

        return back()
            ->with('flash.banner', $msg)
            ->with('flash.bannerStyle', 'success');
    }
}
