<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertiser;
use Illuminate\Http\Request;

class AdvertiserController extends Controller
{
    public function index(Request $request)
    {
        $query = Advertiser::query()->withCount('ads');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('business_name', 'like', '%' . $request->search . '%')
                    ->orWhere('contact_name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $advertisers = $query->latest()->paginate(20);

        return view('admin.advertisers.index', compact('advertisers'));
    }

    public function create()
    {
        return view('admin.advertisers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        Advertiser::create($validated);

        return redirect()->route('admin.advertisers.index')
            ->with('success', 'Advertiser created successfully');
    }

    public function edit(Advertiser $advertiser)
    {
        $advertiser->load('ads');
        return view('admin.advertisers.edit', compact('advertiser'));
    }

    public function update(Request $request, Advertiser $advertiser)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $advertiser->update($validated);

        return redirect()->route('admin.advertisers.index')
            ->with('success', 'Advertiser updated successfully');
    }

    public function destroy(Advertiser $advertiser)
    {
        if ($advertiser->ads()->count() > 0) {
            return back()->with('error', 'Cannot delete advertiser with active ads');
        }

        $advertiser->delete();

        return redirect()->route('admin.advertisers.index')
            ->with('success', 'Advertiser deleted successfully');
    }
}
