<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;

final class UmkmController extends Controller
{
    public function index(): JsonResponse
    {
        $umkm = Umkm::active()
            ->with(['category:id,name,slug,icon,color'])
            ->when(request()->has('kecamatan'), fn ($q) => $q->where('district', request('kecamatan')))
            ->when(request()->has('kategori'), function ($q): void {
                $q->whereHas('category', fn ($c) => $c->where('slug', request('kategori')));
            })
            ->when(request()->filled('q'), function ($q): void {
                $search = '%' . request('q') . '%';
                $q->where(function ($sq) use ($search): void {
                    $sq->where('name', 'like', $search)
                        ->orWhere('description', 'like', $search);
                });
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->jsonPaginate(request()->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $umkm->items(),
            'meta' => [
                'total' => $umkm->total(),
                'per_page' => $umkm->perPage(),
                'current_page' => $umkm->currentPage(),
                'last_page' => $umkm->lastPage(),
                'has_more' => $umkm->hasMorePages(),
            ],
        ]);
    }

    public function show(Umkm $umkm): JsonResponse
    {
        abort_if(! $umkm->isActive(), 404);

        $umkm->load(['category:id,name,slug,icon,color', 'owner:id,name,avatar']);
        $umkm->incrementViewCount();

        return response()->json([
            'success' => true,
            'data' => $umkm,
        ]);
    }
}
