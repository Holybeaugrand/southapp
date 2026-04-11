<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('account.settings.index', [
            'user' => request()->user(),
            'savedSearches' => request()->user()->savedSearches()->latest()->get(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'is_public' => ['nullable', 'boolean'],
            'phone_number' => ['required', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
        ]);

        $request->user()->update([
            'is_public' => (bool) ($validated['is_public'] ?? false),
            'phone_number' => $validated['phone_number'],
            'whatsapp_number' => $validated['whatsapp_number'] ?: $validated['phone_number'],
        ]);

        return back()->with('status', 'Settings saved successfully.');
    }
}
