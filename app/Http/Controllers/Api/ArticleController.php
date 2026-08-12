<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;

final class ArticleController extends Controller
{
    public function index(): JsonResponse
    {
        $articles = Article::published()
            ->with(['author:id,name,avatar', 'category:id,name,slug,color'])
            ->when(request()->filled('q'), function ($q): void {
                $search = '%' . request('q') . '%';
                $q->where(function ($sq) use ($search): void {
                    $sq->where('title', 'like', $search)
                        ->orWhere('excerpt', 'like', $search);
                });
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->jsonPaginate(request()->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $articles->items(),
            'meta' => [
                'total' => $articles->total(),
                'per_page' => $articles->perPage(),
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
            ],
        ]);
    }

    public function show(Article $article): JsonResponse
    {
        abort_if(! $article->isPublished(), 404);

        $article->load([
            'author:id,name,avatar,bio',
            'category:id,name,slug,color',
        ]);
        $article->incrementViewCount();

        return response()->json([
            'success' => true,
            'data' => $article,
        ]);
    }
}
