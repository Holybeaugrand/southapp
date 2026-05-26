<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Business;
use App\Models\Category;
use App\Models\Group;
use App\Models\HeroSlide;
use App\Models\Listing;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $featured = Listing::active()->featured()
            ->with(['city', 'category', 'images', 'user.activeBadges'])
            ->latest('published_at')
            ->take(8)
            ->get();
        $latest = Listing::active()
            ->with(['city', 'category', 'images', 'user.activeBadges'])
            ->latest('published_at')
            ->take(12)
            ->get();
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get();

        $heroStats = [
            'listings' => Listing::active()->count(),
            'members' => User::count(),
            'categories' => Category::where('is_active', true)->count(),
        ];

        $businesses = Business::active()
            ->with(['category', 'city', 'activeBadges'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get();

        $groups = Group::where('status', 'active')
            ->with('category')
            ->orderByDesc('sort_order')
            ->latest()
            ->take(6)
            ->get();

        $heroSlides = HeroSlide::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('home', compact('categories', 'featured', 'latest', 'banners', 'heroStats', 'businesses', 'groups', 'heroSlides'));
    }

    public function welcome()
    {
        return view('welcome');
    }
}
