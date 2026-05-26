<?php

namespace App\Http\Controllers;

use App\Models\User;

class SellerProfileController extends Controller
{
    public function show(User $user)
    {
        $user->load(['sellerProfile.city', 'activeBadges']);

        $listings = $user->listings()
            ->active()
            ->with(['images', 'city', 'category', 'user.activeBadges'])
            ->latest()
            ->paginate(20);

        return view('seller.show', compact('user', 'listings'));
    }
}
