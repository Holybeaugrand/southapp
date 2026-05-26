<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BadgeType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('listings');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('email', 'like', '%' . $request->q . '%');
        }

        $users = $query->latest()->paginate(25);
        $users->load('activeBadges');

        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        $user->load(['badges', 'activeBadges']);
        $badgeTypes = BadgeType::active()->orderBy('priority', 'desc')->get();

        return view('admin.users.edit', compact('user', 'badgeTypes'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone'    => 'nullable|string|max:30',
            'role'     => ['required', Rule::in(['user', 'admin'])],
            'is_active' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        $user->update($data);

        return redirect()->route('admin.users.edit', $user)->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Prevent admins from deleting their own account
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$name}\" has been deleted.");
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated.');
    }

    public function grantBadge(Request $request, User $user)
    {
        $data = $request->validate([
            'badge_type_id' => 'required|exists:badge_types,id',
            'admin_note'    => 'nullable|string|max:500',
            'expires_at'    => 'nullable|date|after:now',
        ]);

        $exists = $user->badges()->where('badge_type_id', $data['badge_type_id'])->first();

        if ($exists) {
            $user->badges()->updateExistingPivot($data['badge_type_id'], [
                'status'        => 'active',
                'granted_by'    => auth()->id(),
                'granted_at'    => now(),
                'admin_note'    => $data['admin_note'] ?? $exists->pivot->admin_note,
                'expires_at'    => $data['expires_at'] ?? null,
                'revoked_at'    => null,
                'revoke_reason' => null,
            ]);
        } else {
            $user->badges()->attach($data['badge_type_id'], [
                'status'     => 'active',
                'granted_by' => auth()->id(),
                'granted_at' => now(),
                'admin_note' => $data['admin_note'] ?? null,
                'expires_at' => $data['expires_at'] ?? null,
            ]);
        }

        return back()->with('success', 'Badge granted to ' . $user->name . '.');
    }

    public function revokeBadge(Request $request, User $user, BadgeType $badge)
    {
        $reason = $request->input('revoke_reason', '');

        $user->badges()->updateExistingPivot($badge->id, [
            'status'        => 'revoked',
            'revoked_at'    => now(),
            'revoke_reason' => $reason,
        ]);

        return back()->with('success', 'Badge revoked from ' . $user->name . '.');
    }
}
