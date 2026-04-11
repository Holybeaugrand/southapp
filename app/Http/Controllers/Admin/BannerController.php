<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBannerRequest;
use App\Models\Banner;

class BannerController extends Controller
{
    public function index()
    {
        return view('admin.banners.index', [
            'banners' => Banner::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(StoreBannerRequest $request)
    {
        Banner::query()->create($request->validated() + [
            'placement' => $request->input('placement', 'homepage'),
            'is_active' => (bool) $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'Banner created.');
    }

    public function update(StoreBannerRequest $request, Banner $banner)
    {
        $banner->update($request->validated() + [
            'placement' => $request->input('placement', 'homepage'),
            'is_active' => (bool) $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Banner updated.');
    }
}
