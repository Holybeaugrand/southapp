<?php

namespace App\Http\Controllers;

use App\Models\DonationSetting;

class DonationController extends Controller
{
    public function show()
    {
        if (! DonationSetting::isAvailable()) {
            return redirect()
                ->route('home')
                ->with('error', 'Donations are currently unavailable.');
        }

        $settings = DonationSetting::publicConfig();

        return view('pages.donate', compact('settings'));
    }

    public function confirm()
    {
        if (! DonationSetting::isAvailable()) {
            return redirect()
                ->route('home')
                ->with('error', 'Donations are currently unavailable.');
        }

        return redirect()
            ->route('donations.show')
            ->with('success', DonationSetting::get('thank_you_message'));
    }
}
