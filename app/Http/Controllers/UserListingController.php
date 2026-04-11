<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Services\ListingService;

class UserListingController extends Controller
{
    public function index()
    {
        $listings = request()->user()
            ->listings()
            ->with(['category', 'city', 'images'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('account.listings.index', compact('listings'));
    }

    public function create()
    {
        return view('account.listings.form', [
            'listing' => new Listing(),
            'categories' => Category::query()->with('subcategories')->orderBy('sort_order')->get(),
            'cities' => City::query()->orderBy('name')->get(),
            'formAction' => route('account.listings.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function store(StoreListingRequest $request, ListingService $listingService)
    {
        $listingService->create($request->user(), $request->validated());

        return redirect()
            ->route('account.listings.index')
            ->with('status', 'Your listing has been submitted for moderation.');
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);
        $listing->load(['images', 'category', 'subcategory', 'city']);

        return view('account.listings.form', [
            'listing' => $listing,
            'categories' => Category::query()->with('subcategories')->orderBy('sort_order')->get(),
            'cities' => City::query()->orderBy('name')->get(),
            'formAction' => route('account.listings.update', $listing),
            'formMethod' => 'PUT',
        ]);
    }

    public function update(UpdateListingRequest $request, Listing $listing, ListingService $listingService)
    {
        $this->authorize('update', $listing);

        $listingService->update($listing, $request->validated());

        return redirect()
            ->route('account.listings.index')
            ->with('status', 'Your listing has been updated.');
    }

    public function markSold(Listing $listing, ListingService $listingService)
    {
        $this->authorize('markSold', $listing);
        $listingService->markAsSold($listing);

        return back()->with('status', 'Listing marked as sold.');
    }
}
