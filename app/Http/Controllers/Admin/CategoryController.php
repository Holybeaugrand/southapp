<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->with('subcategories')->withCount('listings')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated();

        $category = Category::query()->create([
            'name' => $validated['name'],
            'slug' => $this->uniqueCategorySlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'grid',
            'accent_color' => $validated['accent_color'] ?? '#0F8B8D',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
        ]);

        $this->createSubcategories($category, $validated['subcategories'] ?? null);

        return back()->with('status', 'Category created.');
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        $validated = $request->validated();

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? $category->icon,
            'accent_color' => $validated['accent_color'] ?? $category->accent_color,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
        ]);

        $this->createSubcategories($category, $validated['subcategories'] ?? null);

        return back()->with('status', 'Category updated.');
    }

    protected function createSubcategories(Category $category, ?string $subcategories): void
    {
        if (! $subcategories) {
            return;
        }

        foreach (collect(explode(',', $subcategories))->map(fn ($item) => trim($item))->filter() as $name) {
            Subcategory::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'sort_order' => 0,
                ],
            );
        }
    }

    protected function uniqueCategorySlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (Category::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
