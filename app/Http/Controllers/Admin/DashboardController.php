<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'kpis' => [
                'total_listings' => Listing::query()->count(),
                'pending_listings' => Listing::query()->where('status', 'pending')->count(),
                'reported_listings' => Report::query()->where('status', 'pending')->count(),
                'users' => User::query()->count(),
            ],
            'recentListings' => Listing::query()->with(['city', 'user'])->latest()->take(6)->get(),
            'pendingListings' => Listing::query()->with(['city', 'user'])->where('status', 'pending')->latest()->take(6)->get(),
            'reportedListings' => Report::query()->with(['listing', 'reporter'])->where('status', 'pending')->latest()->take(6)->get(),
            'categoryOverview' => Category::query()->withCount('listings')->orderByDesc('listings_count')->take(6)->get(),
            'cityOverview' => City::query()->withCount('listings')->orderByDesc('listings_count')->take(6)->get(),
        ]);
    }
}
