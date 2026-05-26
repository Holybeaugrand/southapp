<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\AdAsset;
use App\Models\AdSlot;
use App\Models\AdSlotAssignment;
use App\Models\Advertiser;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CommunityAdController extends Controller
{
    public function index(Request $request)
    {
        $query = Ad::with(['advertiser', 'assets', 'slots']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('advertiser_id')) {
            $query->where('advertiser_id', $request->advertiser_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('campaign_name', 'like', '%' . $request->search . '%')
                    ->orWhere('headline', 'like', '%' . $request->search . '%');
            });
        }

        $ads = $query->latest()->paginate(20);
        $advertisers = Advertiser::active()->get();
        $slots = AdSlot::active()->get();

        return view('admin.community-ads.index', compact('ads', 'advertisers', 'slots'));
    }

    public function create()
    {
        $advertisers = Advertiser::active()->get();
        $slots = AdSlot::active()->get();

        return view('admin.community-ads.create', compact('advertisers', 'slots'));
    }

    public function createFromBusiness(Business $business)
    {
        $advertisers = Advertiser::active()->get();
        $slots = AdSlot::active()->get();

        $prefill = [
            'title'           => $business->name . ' — Featured Business Ad',
            'headline'        => $business->name,
            'description'     => $business->short_description ?? Str::limit($business->description, 160),
            'cta_text'        => 'Visit Business',
            'cta_url'         => route('businesses.show', $business->slug),
            'whatsapp_number' => $business->whatsapp ?? $business->phone,
            'type'            => 'featured_business',
        ];

        return view('admin.community-ads.create', compact('advertisers', 'slots', 'business', 'prefill'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'advertiser_id' => 'required|exists:advertisers,id',
            'title' => 'required|string|max:255',
            'campaign_name' => 'nullable|string|max:255',
            'headline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_text' => 'nullable|string|max:50',
            'cta_url' => 'nullable|url|max:500',
            'whatsapp_number' => 'nullable|string|max:20',
            'internal_link' => 'nullable|string|max:500',
            'type' => 'required|in:banner,card,sponsored_listing,featured_business,promotional',
            'priority' => 'nullable|integer|min:0|max:100',
            'status' => 'required|in:draft,active,paused,scheduled,expired,archived',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'notes' => 'nullable|string',
            'slots' => 'nullable|array',
            'slots.*' => 'exists:ad_slots,id',
            'banner_desktop' => 'nullable|image|max:2048',
            'banner_tablet' => 'nullable|image|max:2048',
            'banner_mobile' => 'nullable|image|max:2048',
            'banner_all' => 'nullable|image|max:2048',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);

        $ad = Ad::create($validated);

        $this->handleAssetUploads($request, $ad);

        if ($request->filled('slots')) {
            foreach ($request->slots as $index => $slotId) {
                AdSlotAssignment::create([
                    'ad_id' => $ad->id,
                    'slot_id' => $slotId,
                    'sort_order' => $index,
                    'active' => true,
                ]);
            }
        }

        return redirect()->route('admin.community-ads.index')
            ->with('success', 'Ad created successfully');
    }

    public function edit(Ad $communityAd)
    {
        $communityAd->load(['advertiser', 'assets', 'slots']);
        $advertisers = Advertiser::active()->get();
        $slots = AdSlot::active()->get();

        return view('admin.community-ads.edit', compact('communityAd', 'advertisers', 'slots'));
    }

    public function update(Request $request, Ad $communityAd)
    {
        $validated = $request->validate([
            'advertiser_id' => 'required|exists:advertisers,id',
            'title' => 'required|string|max:255',
            'campaign_name' => 'nullable|string|max:255',
            'headline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_text' => 'nullable|string|max:50',
            'cta_url' => 'nullable|url|max:500',
            'whatsapp_number' => 'nullable|string|max:20',
            'internal_link' => 'nullable|string|max:500',
            'type' => 'required|in:banner,card,sponsored_listing,featured_business,promotional',
            'priority' => 'nullable|integer|min:0|max:100',
            'status' => 'required|in:draft,active,paused,scheduled,expired,archived',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'notes' => 'nullable|string',
            'slots' => 'nullable|array',
            'slots.*' => 'exists:ad_slots,id',
            'banner_desktop' => 'nullable|image|max:2048',
            'banner_tablet' => 'nullable|image|max:2048',
            'banner_mobile' => 'nullable|image|max:2048',
            'banner_all' => 'nullable|image|max:2048',
            'remove_assets' => 'nullable|array',
            'remove_assets.*' => 'exists:ad_assets,id',
        ]);

        $communityAd->update($validated);

        if ($request->filled('remove_assets')) {
            foreach ($request->remove_assets as $assetId) {
                $asset = AdAsset::find($assetId);
                if ($asset && $asset->ad_id === $communityAd->id) {
                    Storage::delete($asset->image_path);
                    $asset->delete();
                }
            }
        }

        $this->handleAssetUploads($request, $communityAd);

        $communityAd->assignments()->delete();

        if ($request->filled('slots')) {
            foreach ($request->slots as $index => $slotId) {
                AdSlotAssignment::create([
                    'ad_id' => $communityAd->id,
                    'slot_id' => $slotId,
                    'sort_order' => $index,
                    'active' => true,
                ]);
            }
        }

        return redirect()->route('admin.community-ads.index')
            ->with('success', 'Ad updated successfully');
    }

    public function destroy(Ad $communityAd)
    {
        foreach ($communityAd->assets as $asset) {
            Storage::delete($asset->image_path);
        }

        $communityAd->delete();

        return redirect()->route('admin.community-ads.index')
            ->with('success', 'Ad deleted successfully');
    }

    public function preview(Ad $communityAd)
    {
        $communityAd->load(['advertiser', 'assets', 'slots']);
        return view('admin.community-ads.preview', compact('communityAd'));
    }

    public function updateStatus(Request $request, Ad $communityAd)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,active,paused,scheduled,expired,archived',
        ]);

        $communityAd->update($validated);

        return back()->with('success', 'Ad status updated successfully');
    }

    private function handleAssetUploads(Request $request, Ad $ad): void
    {
        $deviceTypes = ['desktop', 'tablet', 'mobile', 'all'];

        foreach ($deviceTypes as $deviceType) {
            $fieldName = 'banner_' . $deviceType;

            if ($request->hasFile($fieldName)) {
                $file = $request->file($fieldName);
                $path = $file->store('ads/banners', 'public');

                $imageSize = getimagesize($file->getRealPath());

                AdAsset::create([
                    'ad_id' => $ad->id,
                    'device_type' => $deviceType,
                    'image_path' => $path,
                    'alt_text' => $ad->title,
                    'width' => $imageSize[0] ?? null,
                    'height' => $imageSize[1] ?? null,
                    'file_size' => $file->getSize(),
                    'is_primary' => $deviceType === 'all' || $ad->assets()->count() === 0,
                ]);
            }
        }
    }
}
