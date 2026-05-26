<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdPlacement;
use App\Models\AdSetting;
use Illuminate\Http\Request;

class AdminAdController extends Controller
{
    public function index()
    {
        $placements = AdPlacement::orderBy('sort_order')->get();
        $settings = [
            'adsense_client_id' => AdSetting::get('adsense_client_id', ''),
            'ads_enabled' => AdSetting::get('ads_enabled', '0'),
            'ads_txt' => AdSetting::get('ads_txt', ''),
            'admob_app_id' => AdSetting::get('admob_app_id', ''),
            'admob_enabled' => AdSetting::get('admob_enabled', '0'),
        ];

        return view('admin.ads.index', compact('placements', 'settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'adsense_client_id' => 'nullable|string|max:100',
            'ads_enabled' => 'required|in:0,1',
            'ads_txt' => 'nullable|string|max:5000',
            'admob_app_id' => 'nullable|string|max:120',
            'admob_enabled' => 'required|in:0,1',
        ]);

        AdSetting::set('adsense_client_id', $request->adsense_client_id);
        AdSetting::set('ads_enabled', $request->ads_enabled);
        AdSetting::set('ads_txt', $request->ads_txt);
        AdSetting::set('admob_app_id', $request->admob_app_id);
        AdSetting::set('admob_enabled', $request->admob_enabled);
        AdSetting::forgetMany(['mobi_site_id', 'mobi_enabled']);

        if ($request->ads_txt) {
            file_put_contents(public_path('ads.txt'), $request->ads_txt);
        }

        return back()->with('success', 'Ad settings updated.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'provider' => 'required|in:adsense,admob',
            'slot_id' => 'nullable|string|max:100',
            'custom_code' => 'nullable|string|max:5000',
            'format' => 'required|in:auto,horizontal,vertical,rectangle',
            'position' => 'required|string|max:100',
        ]);

        AdPlacement::create($request->only('name', 'provider', 'slot_id', 'custom_code', 'format', 'position'));

        return back()->with('success', 'Ad placement created.');
    }

    public function update(Request $request, AdPlacement $placement)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'provider' => 'required|in:adsense,admob',
            'slot_id' => 'nullable|string|max:100',
            'custom_code' => 'nullable|string|max:5000',
            'format' => 'required|in:auto,horizontal,vertical,rectangle',
            'position' => 'required|string|max:100',
        ]);

        $placement->update($request->only('name', 'provider', 'slot_id', 'custom_code', 'format', 'position'));

        return back()->with('success', 'Ad placement updated.');
    }

    public function toggleActive(AdPlacement $placement)
    {
        $placement->update(['is_active' => !$placement->is_active]);
        return back()->with('success', 'Ad placement ' . ($placement->is_active ? 'enabled' : 'disabled') . '.');
    }

    public function destroy(AdPlacement $placement)
    {
        $placement->delete();
        return back()->with('success', 'Ad placement deleted.');
    }
}
