<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;

class AdTrackingController extends Controller
{
    public function impression(Request $request, Ad $ad)
    {
        if ($ad->isActive()) {
            $ad->incrementImpressions();
        }

        return response()->json(['success' => true]);
    }

    public function click(Request $request, Ad $ad)
    {
        if ($ad->isActive()) {
            $ad->incrementClicks();
        }

        return response()->json(['success' => true]);
    }
}
