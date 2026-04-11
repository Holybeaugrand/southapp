<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Listing;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request, Listing $listing)
    {
        $listing->reports()->create([
            'reporter_id' => $request->user()?->id,
            'reason' => $request->string('reason')->toString(),
            'details' => $request->string('details')->toString() ?: null,
        ]);

        return back()->with('status', 'Thanks. Your report has been sent to the moderation team.');
    }
}
