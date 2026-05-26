<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Listing;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Listing $listing)
    {
        $existing = Favorite::where('user_id', auth()->id())
            ->where('listing_id', $listing->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $isFavorited = false;
        } else {
            Favorite::create([
                'user_id' => auth()->id(),
                'listing_id' => $listing->id,
            ]);
            $isFavorited = true;
        }

        if ($request->wantsJson()) {
            return response()->json(['favorited' => $isFavorited]);
        }

        return back();
    }
}
