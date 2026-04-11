<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\City;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register', [
            'cities' => City::query()->orderBy('name')->get(),
        ]);
    }

    public function store(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'phone_number' => $validated['phone_number'],
            'whatsapp_number' => $validated['whatsapp_number'] ?: $validated['phone_number'],
            'city_id' => $validated['city_id'],
        ]);

        SellerProfile::query()->create([
            'user_id' => $user->id,
            'city_id' => $validated['city_id'],
            'slug' => $this->uniqueSellerSlug($validated['name']),
            'display_name' => $validated['name'],
            'headline' => 'Community seller',
            'about' => 'A trusted community member on SouthApp.',
            'whatsapp_number' => $validated['whatsapp_number'] ?: $validated['phone_number'],
            'phone_number' => $validated['phone_number'],
            'preferred_contact_method' => 'whatsapp',
            'show_phone' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('account.dashboard');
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
