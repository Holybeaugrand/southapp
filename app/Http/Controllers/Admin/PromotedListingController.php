<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;

class PromotedListingController extends Controller
{
    public function index()
    {
        return view('admin.promoted-listings.index', [
            'listings' => Listing::query()
                ->with(['city', 'user'])
                ->published()
                ->orderByDesc('is_promoted')
                ->orderByDesc('views_count')
                ->paginate(16),
        ]);
    }

    public function update(Listing $listing)
    {
        $listing->update([
            'is_promoted' => ! $listing->is_promoted,
        ]);

        return back()->with('status', 'Promoted listing state updated.');
    }
}
