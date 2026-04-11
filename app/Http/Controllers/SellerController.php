<?php

namespace App\Http\Controllers;

use App\Models\SellerProfile;

class SellerController extends Controller
{
    public function show(SellerProfile $sellerProfile)
    {
        $sellerProfile->load(['user.city']);

        $listings = $sellerProfile->listings()
            ->with(['city', 'images'])
            ->published()
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('public.sellers.show', compact('sellerProfile', 'listings'));
    }
}
