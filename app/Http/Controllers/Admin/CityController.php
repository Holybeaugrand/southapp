<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCityRequest;
use App\Models\City;
use Illuminate\Support\Str;

class CityController extends Controller
{
    public function index()
    {
        return view('admin.cities.index', [
            'cities' => City::query()->withCount('listings')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(StoreCityRequest $request)
    {
        $validated = $request->validated();

        City::query()->create([
            'name' => $validated['name'],
            'slug' => $this->uniqueCitySlug($validated['name']),
            'province' => $validated['province'],
            'country' => $validated['country'] ?? 'South Africa',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
        ]);

        return back()->with('status', 'City added.');
    }

    public function update(StoreCityRequest $request, City $city)
    {
        $validated = $request->validated();

        $city->update([
            'name' => $validated['name'],
            'province' => $validated['province'],
            'country' => $validated['country'] ?? 'South Africa',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
        ]);

        return back()->with('status', 'City updated.');
    }

    protected function uniqueCitySlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (City::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
