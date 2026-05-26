<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::active()->with(['city', 'category', 'images', 'user.activeBadges']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qb) use ($q) {
                $qb->where('title', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('subcategory')) {
            $query->where('subcategory_id', $request->subcategory);
        }

        if ($request->filled('city')) {
            $query->where('city_id', $request->city);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        $sort = $request->get('sort', 'newest');
        $query = match ($sort) {
            'price_low' => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'oldest' => $query->oldest('published_at'),
            default => $query->latest('published_at'),
        };

        $listings = $query->paginate(20)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();

        return view('listings.index', compact('listings', 'categories', 'cities'));
    }

    public function show(Listing $listing)
    {
        if ($listing->status !== 'active' && (!auth()->check() || (auth()->id() !== $listing->user_id && !auth()->user()->isAdmin()))) {
            abort(404);
        }

        $listing->load(['images', 'category', 'subcategory', 'city', 'user.sellerProfile', 'user.activeBadges']);
        $listing->incrementViews();

        $similar = Listing::active()
            ->where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->with(['city', 'images', 'user.activeBadges'])
            ->inRandomOrder()
            ->take(6)
            ->get();

        $isFavorited = auth()->check()
            ? auth()->user()->favorites()->where('listing_id', $listing->id)->exists()
            : false;

        return view('listings.show', compact('listing', 'similar', 'isFavorited'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->with('subcategories')->orderBy('sort_order')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();
        $serviceCategories = $categories->where('is_service', true)->pluck('id')->values();

        return view('listings.create', compact('categories', 'cities', 'serviceCategories'));
    }

    public function store(StoreListingRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(6);
        $data['status'] = 'active';
        $data['published_at'] = now();

        // For service listings keep condition null; encode service_meta as JSON
        if (isset($data['service_meta']) && is_array($data['service_meta'])) {
            $data['service_meta'] = array_filter($data['service_meta'], fn($v) => $v !== null && $v !== '');
        }

        unset($data['images'], $data['cover_index']);

        $listing = Listing::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('listings/' . $listing->id, 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'path' => $path,
                    'is_cover' => $i === (int) $request->get('cover_index', 0),
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()->route('listings.show', $listing)
            ->with('success', 'Listing published successfully!');
    }

    public function edit(Listing $listing)
    {
        if (auth()->id() !== $listing->user_id) {
            abort(403);
        }

        $listing->load('images', 'category');
        $categories = Category::where('is_active', true)->with('subcategories')->orderBy('sort_order')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();
        $serviceCategories = $categories->where('is_service', true)->pluck('id')->values();

        return view('listings.edit', compact('listing', 'categories', 'cities', 'serviceCategories'));
    }

    public function update(UpdateListingRequest $request, Listing $listing)
    {
        $data = $request->validated();

        if (isset($data['service_meta']) && is_array($data['service_meta'])) {
            $data['service_meta'] = array_filter($data['service_meta'], fn($v) => $v !== null && $v !== '');
        }

        unset($data['new_images'], $data['remove_images'], $data['cover_image_id']);

        $listing->update($data);

        // Remove images
        if ($request->filled('remove_images')) {
            $imagesToRemove = ListingImage::whereIn('id', $request->remove_images)
                ->where('listing_id', $listing->id)->get();
            foreach ($imagesToRemove as $img) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            }
        }

        // Add new images
        if ($request->hasFile('new_images')) {
            $maxOrder = $listing->images()->max('sort_order') ?? 0;
            foreach ($request->file('new_images') as $i => $image) {
                $path = $image->store('listings/' . $listing->id, 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'path' => $path,
                    'is_cover' => false,
                    'sort_order' => $maxOrder + $i + 1,
                ]);
            }
        }

        // Update cover
        if ($request->filled('cover_image_id')) {
            $listing->images()->update(['is_cover' => false]);
            $listing->images()->where('id', $request->cover_image_id)->update(['is_cover' => true]);
        }

        return redirect()->route('listings.show', $listing)
            ->with('success', 'Listing updated successfully!');
    }

    public function destroy(Listing $listing)
    {
        if (auth()->id() !== $listing->user_id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        foreach ($listing->images as $img) {
            Storage::disk('public')->delete($img->path);
        }
        $listing->delete();

        return redirect()->route('account.listings')->with('success', 'Listing deleted.');
    }

    public function markSold(Listing $listing)
    {
        if (auth()->id() !== $listing->user_id) {
            abort(403);
        }
        $listing->update(['status' => 'sold']);

        return back()->with('success', 'Listing marked as sold.');
    }

    public function markActive(Listing $listing)
    {
        if (auth()->id() !== $listing->user_id) {
            abort(403);
        }
        $listing->update(['status' => 'active']);

        return back()->with('success', 'Listing reactivated.');
    }

    public function subcategories(Category $category)
    {
        return response()->json(
            $category->subcategories()->where('is_active', true)->get(['id', 'name'])
        );
    }
}
