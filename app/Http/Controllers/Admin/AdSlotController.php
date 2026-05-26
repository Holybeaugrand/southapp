<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdSlot;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdSlotController extends Controller
{
    public function index()
    {
        $slots = AdSlot::withCount('assignments')->latest()->get();
        return view('admin.ad-slots.index', compact('slots'));
    }

    public function create()
    {
        $defaults = AdSlot::$defaultDisplaySettings;
        return view('admin.ad-slots.create', compact('defaults'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'code'           => 'required|string|max:100|unique:ad_slots,code',
            'page'           => 'nullable|string|max:100',
            'position'       => 'nullable|string|max:100',
            'description'    => 'nullable|string',
            'type'           => 'required|in:banner,card,inline,sidebar,hero,footer,sponsored',
            'max_ads'        => 'required|integer|min:1|max:10',
            'allow_rotation' => 'boolean',
            'status'         => 'required|in:active,inactive',
        ]);

        $validated['code']             = Str::slug($validated['code']);
        $validated['allow_rotation']   = $request->boolean('allow_rotation');
        $validated['display_settings'] = $this->parseDisplaySettings($request);

        AdSlot::create($validated);

        return redirect()->route('admin.ad-slots.index')
            ->with('success', 'Ad slot created successfully');
    }

    public function edit(AdSlot $adSlot)
    {
        $adSlot->load('assignments.ad');
        $availableAds = Ad::eligible()->get();
        $settings     = $adSlot->getFullDisplaySettings();

        return view('admin.ad-slots.edit', compact('adSlot', 'availableAds', 'settings'));
    }

    public function update(Request $request, AdSlot $adSlot)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'code'           => 'required|string|max:100|unique:ad_slots,code,' . $adSlot->id,
            'page'           => 'nullable|string|max:100',
            'position'       => 'nullable|string|max:100',
            'description'    => 'nullable|string',
            'type'           => 'required|in:banner,card,inline,sidebar,hero,footer,sponsored',
            'max_ads'        => 'required|integer|min:1|max:10',
            'allow_rotation' => 'boolean',
            'status'         => 'required|in:active,inactive',
        ]);

        $validated['code']             = Str::slug($validated['code']);
        $validated['allow_rotation']   = $request->boolean('allow_rotation');
        $validated['display_settings'] = $this->parseDisplaySettings($request);

        $adSlot->update($validated);

        return redirect()->route('admin.ad-slots.index')
            ->with('success', 'Ad slot updated successfully');
    }

    public function destroy(AdSlot $adSlot)
    {
        $adSlot->delete();

        return redirect()->route('admin.ad-slots.index')
            ->with('success', 'Ad slot deleted successfully');
    }

    private function parseDisplaySettings(Request $request): array
    {
        $settings = [];

        foreach (['desktop', 'tablet', 'mobile'] as $device) {
            $prefix = "ds_{$device}_";
            $settings[$device] = [
                'visible'       => $request->boolean("{$prefix}visible", true),
                'max_width'     => $this->sanitizeCssValue($request->input("{$prefix}max_width", '100%')),
                'image_height'  => $this->sanitizeCssValue($request->input("{$prefix}image_height", '')),
                'max_height'    => $this->sanitizeCssValue($request->input("{$prefix}max_height", '')),
                'aspect_ratio'  => $this->sanitizeAspectRatio($request->input("{$prefix}aspect_ratio", '')),
                'margin_top'    => $this->sanitizeCssValue($request->input("{$prefix}margin_top", '')),
                'margin_bottom' => $this->sanitizeCssValue($request->input("{$prefix}margin_bottom", '')),
                'border_radius' => $this->sanitizeCssValue($request->input("{$prefix}border_radius", '')),
            ];
        }

        return $settings;
    }

    private function sanitizeCssValue(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        // Allow only safe CSS value characters: digits, letters, %, px, rem, em, vh, vw, auto, /, space, .
        if (!preg_match('/^[\d\w%.\/ ]+$/', $value)) {
            return '';
        }
        return $value;
    }

    private function sanitizeAspectRatio(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        // Allow only "number/number" or "number:number" format
        if (!preg_match('/^\d+[\/:]?\d*$/', $value)) {
            return '';
        }
        return str_replace(':', '/', $value);
    }
}
