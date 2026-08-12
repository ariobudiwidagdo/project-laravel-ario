<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tourism;
use Illuminate\Http\JsonResponse;

final class TourismController extends Controller
{
    public function index(): JsonResponse
    {
        $tourism = Tourism::active()
            ->with(['category:id,name,slug,icon,color'])
            ->when(request()->has('jenis'), fn ($q) => $q->ofType(request('jenis')))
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
            'data' => $tourism->items(),
            'meta' => [
                'total' => $tourism->total(),
                'per_page' => $tourism->perPage(),
                'current_page' => $tourism->currentPage(),
                'last_page' => $tourism->lastPage(),
            ],
        ]);
    }

    public function show(Tourism $tourism): JsonResponse
    {
        abort_if(! $tourism->isActive(), 404);

        $tourism->load(['category:id,name,slug,icon,color', 'author:id,name,avatar']);
        $tourism->incrementViewCount();

        return response()->json([
            'success' => true,
            'data' => $tourism,
        ]);
    }
}
