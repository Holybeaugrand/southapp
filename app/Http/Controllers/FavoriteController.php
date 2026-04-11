<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = request()->user()
            ->favoriteListings()
            ->with(['category', 'city', 'images', 'user.sellerProfile'])
            ->orderByDesc('favorites.created_at')
            ->paginate(12)
            ->withQueryString();

        return view('account.favorites.index', compact('favorites'));
    }

    public function toggle(Request $request, Listing $listing)
    {
        $user = $request->user();
        $exists = $user->favorites()->where('listing_id', $listing->id)->exists();

        if ($exists) {
            $user->favorites()->where('listing_id', $listing->id)->delete();
        } else {
            $user->favorites()->create(['listing_id' => $listing->id]);
        }

        if ($request->expectsJson()) {
            return response()->json(['saved' => ! $exists]);
        }

        return back()->with('status', $exists ? 'Listing removed from favorites.' : 'Listing saved to favorites.');
    }
}
