<?php

namespace App\Http\Controllers;

use App\Models\SavedSearch;
use Illuminate\Http\Request;

class SavedSearchController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:160'],
            'q' => ['nullable', 'string', 'max:160'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'integer', 'exists:subcategories,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'notify' => ['nullable', 'boolean'],
        ]);

        $request->user()->savedSearches()->create([
            'name' => $validated['name'] ?? ($validated['q'] ?? 'Saved marketplace search'),
            'keyword' => $validated['q'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'subcategory_id' => $validated['subcategory_id'] ?? null,
            'city_id' => $validated['city_id'] ?? null,
            'min_price' => $validated['min_price'] ?? null,
            'max_price' => $validated['max_price'] ?? null,
            'notify' => (bool) ($validated['notify'] ?? false),
            'filters' => $request->except(['_token']),
        ]);

        return back()->with('status', 'Search saved to your account.');
    }

    public function destroy(SavedSearch $savedSearch)
    {
        abort_unless($savedSearch->user_id === request()->user()->id, 403);

        $savedSearch->delete();

        return back()->with('status', 'Saved search removed.');
    }
}
