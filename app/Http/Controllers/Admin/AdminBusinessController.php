<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BadgeType;
use App\Models\Business;
use App\Models\BusinessCategory;
use App\Models\City;
use Illuminate\Http\Request;

class AdminBusinessController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Business::with(['category', 'city', 'user'])->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        if ($request->filled('q')) {
            $query->search($request->q);
        }

        $businesses = $query->paginate(20)->withQueryString();
        $counts = [
            'all'       => Business::count(),
            'pending'   => Business::where('status', 'pending')->count(),
            'active'    => Business::where('status', 'active')->count(),
            'rejected'  => Business::where('status', 'rejected')->count(),
            'suspended' => Business::where('status', 'suspended')->count(),
        ];

        return view('admin.businesses.index', compact('businesses', 'status', 'counts'));
    }

    public function updateStatus(Request $request, Business $business)
    {
        $request->validate(['status' => 'required|in:active,rejected,suspended,pending']);
        $business->update(['status' => $request->status]);

        return back()->with('success', "Business \"{$business->name}\" marked as {$request->status}.");
    }

    public function toggleFeatured(Business $business)
    {
        $business->update(['is_featured' => ! $business->is_featured]);
        return back()->with('success', ($business->is_featured ? 'Featured' : 'Unfeatured') . " \"{$business->name}\".");
    }

    public function toggleVerified(Business $business)
    {
        $business->update(['is_verified' => ! $business->is_verified]);
        return back()->with('success', 'Verification status toggled.');
    }

    public function edit(Business $business)
    {
        $categories = BusinessCategory::where('is_active', true)->orderBy('sort_order')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();
        return view('admin.businesses.edit', compact('business', 'categories', 'cities'));
    }

    public function update(Request $request, Business $business)
    {
        $data = $request->validate([
            'name'                 => 'required|string|max:255',
            'short_description'    => 'nullable|string|max:255',
            'description'          => 'required|string',
            'business_category_id'   => 'required|exists:business_categories,id',
            'city_id'              => 'nullable|exists:cities,id',
            'phone'                => 'nullable|string|max:50',
            'whatsapp'             => 'nullable|string|max:50',
            'email'                => 'nullable|email|max:255',
            'website'              => 'nullable|url|max:255',
            'address'              => 'nullable|string|max:255',
            'operating_hours'      => 'nullable|string|max:255',
            'facebook'             => 'nullable|url|max:255',
            'instagram'            => 'nullable|url|max:255',
            'tiktok'               => 'nullable|url|max:255',
        ]);

        $business->update($data);

        return redirect()->route('admin.businesses.index')->with('success', 'Business updated.');
    }

    public function destroy(Business $business)
    {
        $business->delete();
        return back()->with('success', 'Business deleted.');
    }

    // ---- Categories ----

    public function categories()
    {
        $categories = BusinessCategory::withCount('businesses')->orderBy('sort_order')->get();
        return view('admin.businesses.categories', compact('categories'));
    }

    public function seedCategories()
    {
        $created = 0;
        foreach (BusinessCategory::defaultCategories() as $cat) {
            if (! BusinessCategory::where('slug', $cat['slug'])->exists()) {
                BusinessCategory::create($cat);
                $created++;
            }
        }
        return back()->with('success', "{$created} categories seeded.");
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:80',
            'slug'       => 'required|string|max:80|unique:business_categories,slug',
            'icon'       => 'required|string|max:60',
            'sort_order' => 'nullable|integer|min:0',
            'is_service' => 'nullable|boolean',
        ]);
        $data['is_service'] = $request->boolean('is_service');
        BusinessCategory::create($data);
        return back()->with('success', 'Category created.');
    }

    public function destroyCategory(BusinessCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }

    /* ============================================================
       BUSINESS BADGE ASSIGNMENT
       ============================================================ */

    public function badgeAssignment(Request $request)
    {
        $query = Business::query()
            ->with('category', 'user', 'activeBadges')
            ->latest();

        if ($q = $request->input('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        $businesses = $query->paginate(20)->withQueryString();
        $badgeTypes = BadgeType::active()->ordered()->get();

        return view('admin.businesses.badges', compact('businesses', 'badgeTypes'));
    }

    public function grantBadge(Request $request, Business $business)
    {
        $data = $request->validate([
            'badge_type_id' => 'required|exists:badge_types,id',
            'admin_note'    => 'nullable|string|max:500',
            'expires_at'    => 'nullable|date|after:now',
        ]);

        $exists = $business->badges()->where('badge_type_id', $data['badge_type_id'])->first();

        if ($exists) {
            $business->badges()->updateExistingPivot($data['badge_type_id'], [
                'status'        => 'active',
                'granted_by'    => auth()->id(),
                'granted_at'    => now(),
                'admin_note'    => $data['admin_note'] ?? $exists->pivot->admin_note,
                'expires_at'    => $data['expires_at'] ?? null,
                'revoked_at'    => null,
                'revoke_reason' => null,
            ]);
        } else {
            $business->badges()->attach($data['badge_type_id'], [
                'status'     => 'active',
                'granted_by' => auth()->id(),
                'granted_at' => now(),
                'admin_note' => $data['admin_note'] ?? null,
                'expires_at' => $data['expires_at'] ?? null,
            ]);
        }

        return back()->with('success', "Badge granted to {$business->name}.");
    }

    public function revokeBadge(Request $request, Business $business, BadgeType $badge)
    {
        $reason = $request->input('revoke_reason', '');

        $business->badges()->updateExistingPivot($badge->id, [
            'status'        => 'revoked',
            'revoked_at'    => now(),
            'revoke_reason' => $reason,
        ]);

        return back()->with('success', "Badge revoked from {$business->name}.");
    }
}
