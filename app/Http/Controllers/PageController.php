<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;

class PageController extends Controller
{
    public function categories()
    {
        $categories = Category::where('is_active', true)
            ->withCount(['listings' => fn($q) => $q->where('status', 'active')])
            ->with('subcategories')
            ->orderBy('sort_order')
            ->get();

        return view('pages.categories', compact('categories'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function help()
    {
        return view('pages.help');
    }

    public function offline()
    {
        return view('pages.offline');
    }

    public function showPage(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();
        return view('pages.dynamic', compact('page'));
    }
}
