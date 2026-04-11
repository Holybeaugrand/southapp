<?php

namespace App\Services;

use App\Models\Banner;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\User;

class HomePageService
{
    public function getPublicHomeData(?User $user = null): array
    {
        $featured = Listing::query()
            ->with(['category', 'city', 'images'])
            ->published()
            ->where('is_featured', true)
            ->latest('published_at')
            ->take(8)
            ->get();

        $latest = Listing::query()
            ->with(['category', 'city', 'images'])
            ->published()
            ->latest('published_at')
            ->take(8)
            ->get();

        $recommendedQuery = Listing::query()
            ->with(['category', 'city', 'images'])
            ->published();

        if ($user?->city_id) {
            $recommendedQuery->where('city_id', $user->city_id);
        }

        return [
            'banners' => Banner::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'featuredListings' => $featured,
            'latestListings' => $latest,
            'recommendedListings' => $recommendedQuery
                ->orderByDesc('is_promoted')
                ->orderByDesc('views_count')
                ->take(6)
                ->get(),
            'categories' => Category::query()->where('is_featured', true)->orderBy('sort_order')->take(8)->get(),
            'featuredCities' => City::query()->where('is_featured', true)->orderBy('sort_order')->take(6)->get(),
            'metrics' => [
                'active_listings' => Listing::query()->published()->count(),
                'sellers' => User::query()->whereHas('listings')->count(),
                'cities' => City::query()->count(),
            ],
        ];
    }
}
