<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class AdminListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['user', 'category', 'city', 'images']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        $listings = $query->latest()->paginate(25);

        return view('admin.listings.index', compact('listings'));
    }

    public function approve(Listing $listing)
    {
        $listing->update(['status' => 'active', 'published_at' => now()]);
        return back()->with('success', 'Listing approved.');
    }

    public function reject(Listing $listing)
    {
        $listing->update(['status' => 'rejected']);
        return back()->with('success', 'Listing rejected.');
    }

    public function toggleFeatured(Listing $listing)
    {
        $listing->update(['is_featured' => !$listing->is_featured]);
        return back()->with('success', 'Featured status updated.');
    }

    public function togglePromoted(Listing $listing)
    {
        $listing->update([
            'is_promoted' => !$listing->is_promoted,
            'promoted_until' => !$listing->is_promoted ? now()->addDays(30) : null,
        ]);
        return back()->with('success', 'Promoted status updated.');
    }

    public function destroy(Listing $listing)
    {
        foreach ($listing->images as $img) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($img->path);
        }
        $listing->delete();
        return back()->with('success', 'Listing deleted.');
    }

    public function edit(Listing $listing)
    {
        $listing->load('images', 'user');
        $categories = \App\Models\Category::orderBy('name')->get();
        $cities = \App\Models\City::orderBy('name')->get();
        $conditions = ['new', 'like_new', 'good', 'fair', 'poor'];

        return view('admin.listings.edit', compact('listing', 'categories', 'cities', 'conditions'));
    }

    public function update(Request $request, Listing $listing)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'condition' => ['required', 'in:new,like_new,good,fair,poor'],
            'status' => ['required', 'in:active,pending,sold,draft,rejected,expired'],
            'is_featured' => ['boolean'],
            'is_promoted' => ['boolean'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_promoted'] = $request->boolean('is_promoted');

        if ($data['is_promoted'] && !$listing->is_promoted) {
            $data['promoted_until'] = now()->addDays(30);
        } elseif (!$data['is_promoted']) {
            $data['promoted_until'] = null;
        }

        $listing->update($data);

        return redirect()->route('admin.listings.index')->with('success', 'Listing updated successfully.');
    }

    public function uploadImage(Request $request, Listing $listing)
    {
        $request->validate([
            'images' => ['required', 'array', 'max:10'],
            'images.*' => ['required', 'image', 'max:5120'], // 5MB max
        ]);

        $uploaded = 0;
        foreach ($request->file('images') as $image) {
            $path = $image->store('listings/' . $listing->id, 'public');
            
            // Set as cover if first image and no existing cover
            $isCover = $listing->images()->count() === 0;
            
            $listing->images()->create([
                'path' => $path,
                'is_cover' => $isCover,
                'sort_order' => $listing->images()->count(),
            ]);
            $uploaded++;
        }

        return back()->with('success', "{$uploaded} image(s) uploaded successfully.");
    }

    public function deleteImage(Listing $listing, $imageId)
    {
        $image = $listing->images()->findOrFail($imageId);
        
        // Delete file from storage
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->path);
        
        $wasCover = $image->is_cover;
        $image->delete();
        
        // If deleted image was cover, set new cover
        if ($wasCover) {
            $newCover = $listing->images()->first();
            if ($newCover) {
                $newCover->update(['is_cover' => true]);
            }
        }

        return back()->with('success', 'Image deleted.');
    }

    public function setCoverImage(Listing $listing, $imageId)
    {
        $image = $listing->images()->findOrFail($imageId);
        
        // Remove cover from all other images
        $listing->images()->update(['is_cover' => false]);
        
        // Set this as cover
        $image->update(['is_cover' => true]);

        return back()->with('success', 'Cover image updated.');
    }
}
