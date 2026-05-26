<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCityController extends Controller
{
    public function index()
    {
        $cities = City::withCount('listings')->orderBy('sort_order')->get();
        return view('admin.cities.index', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'province' => 'nullable|string|max:255',
        ]);

        City::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'province' => $request->province,
            'sort_order' => City::max('sort_order') + 1,
        ]);

        return back()->with('success', 'City created.');
    }

    public function update(Request $request, City $city)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'province' => 'nullable|string|max:255',
        ]);

        $city->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'province' => $request->province,
        ]);

        return back()->with('success', 'City updated.');
    }

    public function toggleActive(City $city)
    {
        $city->update(['is_active' => !$city->is_active]);
        return back()->with('success', 'City status updated.');
    }

    public function destroy(City $city)
    {
        $city->delete();
        return back()->with('success', 'City deleted.');
    }
}
