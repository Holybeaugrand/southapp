<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThemeSetting;
use Illuminate\Http\Request;

class AdminThemeController extends Controller
{
    public function index()
    {
        $settings = ThemeSetting::effective();
        $presets  = ThemeSetting::presets();
        $cssVars  = ThemeSetting::cssVars();

        return view('admin.theme.index', compact('settings', 'presets', 'cssVars'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'primary'      => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'bg'           => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'card'         => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_primary' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'border'       => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'success'      => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'warning'      => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'danger'       => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'radius'       => ['required', 'integer', 'min:0', 'max:30'],
        ]);

        ThemeSetting::setMany($request->only([
            'primary', 'bg', 'card', 'text_primary',
            'border', 'success', 'warning', 'danger', 'radius',
        ]));

        return back()->with('success', 'Theme saved and applied across the platform.');
    }

    public function reset()
    {
        ThemeSetting::clearAll();
        return back()->with('success', 'Theme reset to SouthApp defaults.');
    }

    public function preset(Request $request)
    {
        $request->validate(['preset' => 'required|string']);
        $presets = ThemeSetting::presets();
        $key     = $request->input('preset');

        if (!isset($presets[$key])) {
            return back()->withErrors(['preset' => 'Preset not found.']);
        }

        $preset = $presets[$key];
        ThemeSetting::setMany(array_filter($preset, fn($k) => $k !== 'name', ARRAY_FILTER_USE_KEY));

        return back()->with('success', "Theme preset \"{$preset['name']}\" applied.");
    }
}
