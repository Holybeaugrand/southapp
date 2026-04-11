<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $listings = Listing::query()
            ->with(['category', 'city', 'user'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.listings.index', compact('listings'));
    }

    public function update(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject,feature,unfeature,promote,unpromote'],
        ]);

        match ($validated['action']) {
            'approve' => $listing->update([
                'status' => 'published',
                'approved_at' => now(),
                'published_at' => $listing->published_at ?? now(),
            ]),
            'reject' => $listing->update(['status' => 'rejected']),
            'feature' => $listing->update(['is_featured' => true]),
            'unfeature' => $listing->update(['is_featured' => false]),
            'promote' => $listing->update(['is_promoted' => true]),
            'unpromote' => $listing->update(['is_promoted' => false]),
        };

        return back()->with('status', 'Listing moderation action applied.');
    }
}
