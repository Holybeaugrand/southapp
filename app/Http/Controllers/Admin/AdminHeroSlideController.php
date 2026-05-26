<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminHeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.hero-slides.index', compact('slides'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:120',
            'subtitle'        => 'nullable|string|max:255',
            'cta_text'        => 'nullable|string|max:60',
            'cta_url'         => 'nullable|string|max:500',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'overlay_opacity' => 'nullable|integer|min:0|max:100',
            'text_align'      => 'nullable|in:left,center,right',
            'text_color'      => 'nullable|string|max:30',
            'sort_order'      => 'nullable|integer|min:0',
            'is_active'       => 'nullable|boolean',
        ]);

        $data['is_active']       = $request->boolean('is_active', true);
        $data['overlay_opacity'] = $data['overlay_opacity'] ?? 40;
        $data['text_align']      = $data['text_align'] ?? 'center';
        $data['text_color']      = $data['text_color'] ?? '#ffffff';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hero-slides', 'public');
        }

        HeroSlide::create($data);

        return back()->with('success', 'Slide created successfully.');
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:120',
            'subtitle'        => 'nullable|string|max:255',
            'cta_text'        => 'nullable|string|max:60',
            'cta_url'         => 'nullable|string|max:500',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'overlay_opacity' => 'nullable|integer|min:0|max:100',
            'text_align'      => 'nullable|in:left,center,right',
            'text_color'      => 'nullable|string|max:30',
            'sort_order'      => 'nullable|integer|min:0',
            'is_active'       => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            if ($heroSlide->image) Storage::disk('public')->delete($heroSlide->image);
            $data['image'] = $request->file('image')->store('hero-slides', 'public');
        }

        $heroSlide->update($data);

        return back()->with('success', 'Slide updated.');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->image) Storage::disk('public')->delete($heroSlide->image);
        $heroSlide->delete();
        return back()->with('success', 'Slide deleted.');
    }

    public function reorder(Request $request)
    {
        $request->validate(['order' => 'required|array', 'order.*' => 'integer']);
        foreach ($request->order as $i => $id) {
            HeroSlide::where('id', $id)->update(['sort_order' => $i]);
        }
        return response()->json(['ok' => true]);
    }
}
