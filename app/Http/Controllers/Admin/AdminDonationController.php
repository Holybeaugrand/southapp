<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationSetting;
use Illuminate\Http\Request;

class AdminDonationController extends Controller
{
    public function index()
    {
        $settings = DonationSetting::publicConfig();
        $summary = [
            'status' => $settings['available'] ? 'Live' : ($settings['enabled'] === '1' ? 'Needs setup' : 'Disabled'),
            'status_class' => $settings['available'] ? 'sa-badge-success' : ($settings['enabled'] === '1' ? 'sa-badge-warning' : 'sa-badge-muted'),
            'reference' => trim((string) ($settings['reference'] ?? '')) !== '' ? $settings['reference'] : 'Not required',
        ];

        return view('admin.donations.index', compact('settings', 'summary'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'enabled' => ['required', 'in:0,1'],
            'button_label' => ['required', 'string', 'max:24'],
            'headline' => ['required', 'string', 'max:80'],
            'intro_text' => ['required', 'string', 'max:300'],
            'provider_name' => ['required', 'string', 'max:60'],
            'phone_number' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\\-\\s]{6,40}$/', 'required_if:enabled,1'],
            'reference' => ['nullable', 'string', 'max:40'],
            'instructions' => ['required', 'string', 'max:1000'],
            'thank_you_title' => ['required', 'string', 'max:80'],
            'thank_you_message' => ['required', 'string', 'max:200'],
            'privacy_note' => ['required', 'string', 'max:220'],
        ]);

        DonationSetting::setMany($data);

        return redirect()
            ->route('admin.donations.index')
            ->with('success', 'Donation settings saved successfully.');
    }

    public function reset()
    {
        DonationSetting::clearAll();

        return redirect()
            ->route('admin.donations.index')
            ->with('success', 'Donation settings reset to defaults.');
    }
}
