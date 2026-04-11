<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load(['sellerProfile', 'city']);

        return view('account.dashboard', [
            'user' => $user,
            'stats' => [
                'listings' => $user->listings()->count(),
                'pending' => $user->listings()->where('status', 'pending')->count(),
                'favorites' => $user->favorites()->count(),
                'inquiries' => $user->receivedInquiries()->count(),
            ],
            'recentListings' => $user->listings()->with(['city', 'images'])->latest()->take(4)->get(),
            'recentNotifications' => $user->marketplaceNotifications()->latest()->take(5)->get(),
        ]);
    }
}
