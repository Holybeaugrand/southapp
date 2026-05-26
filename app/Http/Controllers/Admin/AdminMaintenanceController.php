<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMaintenanceController extends Controller
{
    public function index()
    {
        $settings  = MaintenanceSetting::current();
        $templates = MaintenanceSetting::templates();

        return view('admin.maintenance.index', compact('settings', 'templates'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'is_enabled'       => 'boolean',
            'template'         => 'required|in:countdown,minimal,branded',
            'title'            => 'required|string|max:200',
            'message'          => 'nullable|string|max:1000',
            'expected_back_at' => 'nullable|date',
            'contact_email'    => 'nullable|email|max:200',
            'show_countdown'   => 'boolean',
            'allowed_ips'      => 'nullable|string',
            'bg_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $settings = MaintenanceSetting::current();

        $data['is_enabled']     = $request->boolean('is_enabled');
        $data['show_countdown'] = $request->boolean('show_countdown');

        if ($request->hasFile('bg_image')) {
            if ($settings->bg_image && Storage::disk('public')->exists($settings->bg_image)) {
                Storage::disk('public')->delete($settings->bg_image);
            }
            $data['bg_image'] = $request->file('bg_image')->store('maintenance', 'public');
        }

        if ($request->boolean('remove_bg_image')) {
            if ($settings->bg_image && Storage::disk('public')->exists($settings->bg_image)) {
                Storage::disk('public')->delete($settings->bg_image);
            }
            $data['bg_image'] = null;
        }

        $settings->update($data);
        MaintenanceSetting::clearCache();

        return back()->with('success', $data['is_enabled']
            ? 'Maintenance mode enabled. The site is now showing the maintenance page to visitors.'
            : 'Maintenance mode disabled. Your site is live again.');
    }

    public function toggle(Request $request)
    {
        $settings = MaintenanceSetting::current();
        $settings->update(['is_enabled' => !$settings->is_enabled]);
        MaintenanceSetting::clearCache();

        return back()->with('success', $settings->is_enabled
            ? 'Maintenance mode is now OFF — site is live.'
            : 'Maintenance mode is now ON — visitors see the maintenance page.');
    }

    public function preview()
    {
        $settings = MaintenanceSetting::current();
        return view('maintenance', compact('settings'));
    }
}
