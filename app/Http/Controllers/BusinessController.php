<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessCategory;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    /* ===========================
     *  PUBLIC PAGES
     * =========================== */

    public function index(Request $request)
    {
        $query = Business::active()
            ->with(['category', 'city', 'user.activeBadges', 'activeBadges'])
            ->search($request->q);

        if ($request->filled('category')) {
            $query->where('business_category_id', $request->category);
        }
        if ($request->filled('city')) {
            $query->where('city_id', $request->city);
        }

        $sort = $request->get('sort', 'newest');
        $query = match ($sort) {
            'name'     => $query->orderBy('name'),
            'popular'  => $query->orderByDesc('views_count'),
            default    => $query->orderByDesc('is_featured')->latest(),
        };

        $businesses = $query->paginate(12)->withQueryString();
        $categories = BusinessCategory::where('is_active', true)->orderBy('sort_order')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();
        $featured = Business::featured()->with(['category', 'city', 'activeBadges'])->take(6)->get();

        return view('businesses.index', compact('businesses', 'categories', 'cities', 'featured', 'sort'));
    }

    public function show(Business $business)
    {
        if ($business->status !== 'active' && (! auth()->check() || auth()->id() !== $business->user_id)) {
            abort(404);
        }

        $business->load(['category', 'city', 'user.activeBadges', 'activeBadges']);
        $business->incrementViews();

        $related = Business::active()
            ->where('id', '!=', $business->id)
            ->where('business_category_id', $business->business_category_id)
            ->with(['category', 'city', 'activeBadges'])
            ->take(4)
            ->inRandomOrder()
            ->get();

        return view('businesses.show', compact('business', 'related'));
    }

    /* ===========================
     *  ACCOUNT (MY BUSINESSES)
     * =========================== */

    public function myBusinesses()
    {
        $businesses = auth()->user()->businesses()
            ->with(['category', 'activeBadges'])
            ->latest()
            ->get();

        return view('account.businesses', compact('businesses'));
    }

    public function create()
    {
        $categories = BusinessCategory::where('is_active', true)->orderBy('sort_order')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();
        return view('businesses.create', compact('categories', 'cities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                 => 'required|string|max:120',
            'business_category_id' => 'required|exists:business_categories,id',
            'city_id'              => 'nullable|exists:cities,id',
            'description'          => 'required|string|max:3000',
            'short_description'    => 'nullable|string|max:200',
            'phone'                => 'nullable|string|max:30',
            'whatsapp'             => 'nullable|string|max:30',
            'email'                => 'nullable|email|max:150',
            'website'              => 'nullable|url|max:255',
            'address'              => 'nullable|string|max:255',
            'operating_hours'      => 'nullable|string|max:200',
            'facebook'                          => 'nullable|url|max:255',
            'instagram'                         => 'nullable|url|max:255',
            'tiktok'                            => 'nullable|url|max:255',
            'logo'                              => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'cover_image'                       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'service_meta'                      => 'nullable|array',
            'service_meta.service_type'         => 'nullable|string|max:120',
            'service_meta.delivery_mode'        => 'nullable|in:in_person,online,both',
            'service_meta.price_from'           => 'nullable|numeric|min:0',
            'service_meta.price_to'             => 'nullable|numeric|min:0',
            'service_meta.availability'         => 'nullable|string|max:255',
            'service_meta.qualifications'       => 'nullable|string|max:255',
            'service_meta.portfolio_url'        => 'nullable|url|max:500',
        ]);

        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        $data['status'] = 'pending';

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('businesses/logos', 'public');
        }
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('businesses/covers', 'public');
        }

        unset($data['logo_file'], $data['cover_file']);
        Business::create($data);

        return redirect()->route('account.businesses')->with('success', 'Business submitted for review!');
    }

    public function edit(Business $business)
    {
        $this->authorize('update', $business);
        $categories = BusinessCategory::where('is_active', true)->orderBy('sort_order')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();
        return view('businesses.edit', compact('business', 'categories', 'cities'));
    }

    public function update(Request $request, Business $business)
    {
        $this->authorize('update', $business);

        $data = $request->validate([
            'name'                 => 'required|string|max:120',
            'business_category_id' => 'required|exists:business_categories,id',
            'city_id'              => 'nullable|exists:cities,id',
            'description'          => 'required|string|max:3000',
            'short_description'    => 'nullable|string|max:200',
            'phone'                => 'nullable|string|max:30',
            'whatsapp'             => 'nullable|string|max:30',
            'email'                => 'nullable|email|max:150',
            'website'              => 'nullable|url|max:255',
            'address'              => 'nullable|string|max:255',
            'operating_hours'      => 'nullable|string|max:200',
            'facebook'                          => 'nullable|url|max:255',
            'instagram'                         => 'nullable|url|max:255',
            'tiktok'                            => 'nullable|url|max:255',
            'logo'                              => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'cover_image'                       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'service_meta'                      => 'nullable|array',
            'service_meta.service_type'         => 'nullable|string|max:120',
            'service_meta.delivery_mode'        => 'nullable|in:in_person,online,both',
            'service_meta.price_from'           => 'nullable|numeric|min:0',
            'service_meta.price_to'             => 'nullable|numeric|min:0',
            'service_meta.availability'         => 'nullable|string|max:255',
            'service_meta.qualifications'       => 'nullable|string|max:255',
            'service_meta.portfolio_url'        => 'nullable|url|max:500',
        ]);

        if ($request->hasFile('logo')) {
            if ($business->logo) Storage::disk('public')->delete($business->logo);
            $data['logo'] = $request->file('logo')->store('businesses/logos', 'public');
        }
        if ($request->hasFile('cover_image')) {
            if ($business->cover_image) Storage::disk('public')->delete($business->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('businesses/covers', 'public');
        }

        $business->update($data);

        return redirect()->route('account.businesses')->with('success', 'Business updated!');
    }

    public function destroy(Business $business)
    {
        $this->authorize('delete', $business);

        if ($business->logo) Storage::disk('public')->delete($business->logo);
        if ($business->cover_image) Storage::disk('public')->delete($business->cover_image);

        $business->delete();
        return redirect()->route('account.businesses')->with('success', 'Business deleted.');
    }
}
