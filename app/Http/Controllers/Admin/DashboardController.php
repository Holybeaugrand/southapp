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
        $stats = [
            'total_users' => User::count(),
            'total_listings' => Listing::count(),
            'active_listings' => Listing::where('status', 'active')->count(),
            'pending_listings' => Listing::where('status', 'pending')->count(),
            'reported_listings' => Report::where('status', 'pending')->count(),
            'total_categories' => Category::count(),
            'total_cities' => City::count(),
        ];

        $recentListings = Listing::with(['user', 'category', 'city'])
            ->latest()
            ->take(10)
            ->get();

        $pendingListings = Listing::with(['user', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();

        $pendingReports = Report::with(['user', 'listing'])
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentListings', 'pendingListings', 'pendingReports'));
    }
}
