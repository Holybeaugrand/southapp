<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string|max:2000',
        ]);

        Report::create([
            'user_id' => auth()->id(),
            'listing_id' => $listing->id,
            'reason' => $request->reason,
            'details' => $request->details,
        ]);

        return back()->with('success', 'Report submitted. Thank you for keeping our community safe.');
    }
}
