<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;

final class CategoryController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Category::class);
    }

    public function index(): View
    {
        $type = request()->get('type', 'umkm');

        $categories = Category::query()
            ->when($type, fn ($q) => $q->ofType($type))
            ->withCount(['umkm', 'tourism', 'articles'])
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'type'));
    }

    public function create(): View
    {
        $category = new Category();
        $category->type = request()->get('type', Category::TYPE_UMKM);

        return view('admin.categories.create-edit', compact('category'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return to_route('admin.kategori.index', ['type' => $request->type])
            ->with('flash.banner', 'Kategori berhasil ditambahkan!')
            ->with('flash.bannerStyle', 'success');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.create-edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return to_route('admin.kategori.index', ['type' => $category->type])
            ->with('flash.banner', 'Kategori berhasil diperbarui!')
            ->with('flash.bannerStyle', 'success');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $type = $category->type;
        $category->delete();

        return to_route('admin.kategori.index', ['type' => $type])
            ->with('flash.banner', 'Kategori berhasil dihapus!')
            ->with('flash.bannerStyle', 'danger');
    }
}
