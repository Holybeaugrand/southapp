<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\City;
use App\Models\SellerProfile;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('account.profile.edit', [
            'user' => request()->user()->load('sellerProfile'),
            'cities' => City::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? $validated['phone_number'],
            'city_id' => $validated['city_id'],
            'bio' => $validated['bio'] ?? null,
        ]);

        $profile = $user->sellerProfile()->firstOrNew();

        $profile->fill([
            'city_id' => $validated['city_id'],
            'slug' => $profile->slug ?: $this->uniqueSellerSlug($validated['display_name']),
            'display_name' => $validated['display_name'],
            'headline' => $validated['headline'] ?? null,
            'about' => $validated['about'] ?? null,
            'whatsapp_number' => $validated['whatsapp_number'] ?? $validated['phone_number'],
            'phone_number' => $validated['phone_number'],
            'preferred_contact_method' => $validated['preferred_contact_method'],
            'show_phone' => (bool) ($validated['show_phone'] ?? false),
        ]);

        $user->sellerProfile()->save($profile);

        return back()->with('status', 'Your seller profile has been updated.');
    }

    protected function uniqueSellerSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (SellerProfile::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
