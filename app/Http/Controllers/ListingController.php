<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $listings = Listing::query()
            ->with(['category', 'subcategory', 'city', 'images', 'user.sellerProfile'])
            ->published()
            ->filter($request->all())
            ->paginate(12)
            ->withQueryString();

        return view('public.listings.index', [
            'listings' => $listings,
            'activeFilters' => $request->all(),
        ]);
    }

    public function show(Request $request, Listing $listing)
    {
        $user = $request->user();

        abort_if(
            $listing->status !== 'published' && (! $user || (! $user->isAdmin() && $listing->user_id !== $user->id)),
            404
        );

        $listing->load([
            'category',
            'subcategory',
            'city',
            'images',
            'user.city',
            'user.sellerProfile',
        ]);

        if ($listing->status === 'published') {
            $listing->increment('views_count');
        }

        $similarListings = Listing::query()
            ->with(['city', 'images', 'user.sellerProfile'])
            ->published()
            ->where('category_id', $listing->category_id)
            ->whereKeyNot($listing->id)
            ->take(6)
            ->get();

        return view('public.listings.show', compact('listing', 'similarListings'));
    }
}
