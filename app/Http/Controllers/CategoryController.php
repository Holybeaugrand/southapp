<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->with('subcategories')
            ->withCount([
                'listings as live_listings_count' => fn ($query) => $query->published(),
            ])
            ->orderBy('sort_order')
            ->get();

        return view('public.categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $listings = Listing::query()
            ->with(['city', 'images', 'user.sellerProfile'])
            ->published()
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('public.categories.show', compact('category', 'listings'));
    }
}
