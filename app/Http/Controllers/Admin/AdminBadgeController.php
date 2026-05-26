<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BadgeType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminBadgeController extends Controller
{
    /* ============================================================
       BADGE TYPES MANAGEMENT
       ============================================================ */

    public function index()
    {
        $badgeTypes = BadgeType::ordered()
            ->withCount(['users as total_users' => function ($q) {
                $q->where('user_badges.status', 'active');
            }, 'users as pending_users' => function ($q) {
                $q->where('user_badges.status', 'pending');
            }])
            ->get();

        return view('admin.badges.index', compact('badgeTypes'));
    }

    public function create()
    {
        return view('admin.badges.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:100',
            'icon'              => 'required|string|max:80',
            'color'             => 'required|string|max:20',
            'bg_color'          => 'required|string|max:20',
            'label'             => 'required|string|max:40',
            'description'       => 'nullable|string|max:500',
            'priority'          => 'required|integer|min:0|max:999',
            'is_active'         => 'boolean',
            'is_public'         => 'boolean',
            'requires_approval' => 'boolean',
            'show_on_listings'  => 'boolean',
            'show_on_profile'   => 'boolean',
            'show_on_card'      => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active']         = $request->boolean('is_active');
        $data['is_public']         = $request->boolean('is_public');
        $data['requires_approval'] = $request->boolean('requires_approval');
        $data['show_on_listings']  = $request->boolean('show_on_listings');
        $data['show_on_profile']   = $request->boolean('show_on_profile');
        $data['show_on_card']      = $request->boolean('show_on_card');

        BadgeType::create($data);

        return redirect()->route('admin.badges.index')->with('success', 'Badge type created.');
    }

    public function edit(BadgeType $badge)
    {
        return view('admin.badges.edit', compact('badge'));
    }

    public function update(Request $request, BadgeType $badge)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:100',
            'icon'              => 'required|string|max:80',
            'color'             => 'required|string|max:20',
            'bg_color'          => 'required|string|max:20',
            'label'             => 'required|string|max:40',
            'description'       => 'nullable|string|max:500',
            'priority'          => 'required|integer|min:0|max:999',
            'is_active'         => 'boolean',
            'is_public'         => 'boolean',
            'requires_approval' => 'boolean',
            'show_on_listings'  => 'boolean',
            'show_on_profile'   => 'boolean',
            'show_on_card'      => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active']         = $request->boolean('is_active');
        $data['is_public']         = $request->boolean('is_public');
        $data['requires_approval'] = $request->boolean('requires_approval');
        $data['show_on_listings']  = $request->boolean('show_on_listings');
        $data['show_on_profile']   = $request->boolean('show_on_profile');
        $data['show_on_card']      = $request->boolean('show_on_card');

        $badge->update($data);

        return redirect()->route('admin.badges.index')->with('success', 'Badge type updated.');
    }

    public function destroy(BadgeType $badge)
    {
        $badge->delete();
        return redirect()->route('admin.badges.index')->with('success', 'Badge type deleted.');
    }

    public function toggleActive(BadgeType $badge)
    {
        $badge->update(['is_active' => ! $badge->is_active]);
        return back()->with('success', ($badge->is_active ? 'Enabled' : 'Disabled') . ' badge type.');
    }

    public function seed()
    {
        $created = 0;
        foreach (BadgeType::defaultBadges() as $defaults) {
            if (! BadgeType::where('slug', $defaults['slug'])->exists()) {
                BadgeType::create(array_merge($defaults, [
                    'is_active' => true,
                    'is_public' => true,
                    'requires_approval' => true,
                    'show_on_listings' => true,
                    'show_on_profile' => true,
                ]));
                $created++;
            }
        }
        return back()->with('success', "{$created} default badge type(s) created.");
    }

    /* ============================================================
       USER BADGE ASSIGNMENT
       ============================================================ */

    public function users(Request $request)
    {
        $query = User::query()->withCount('listings');

        if ($q = $request->input('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->orderBy('name')->paginate(25)->withQueryString();
        $badgeTypes = BadgeType::active()->ordered()->get();

        // Eager load active badges for these users
        $users->load('activeBadges');

        return view('admin.badges.users', compact('users', 'badgeTypes'));
    }

    public function grant(Request $request, User $user)
    {
        $data = $request->validate([
            'badge_type_id' => 'required|exists:badge_types,id',
            'admin_note'    => 'nullable|string|max:500',
            'expires_at'    => 'nullable|date|after:now',
        ]);

        $exists = $user->badges()->where('badge_type_id', $data['badge_type_id'])->first();

        if ($exists) {
            // Re-activate if previously revoked
            $user->badges()->updateExistingPivot($data['badge_type_id'], [
                'status'      => 'active',
                'granted_by'  => auth()->id(),
                'granted_at'  => now(),
                'admin_note'  => $data['admin_note'] ?? $exists->pivot->admin_note,
                'expires_at'  => $data['expires_at'] ?? null,
                'revoked_at'  => null,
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

    public function revoke(Request $request, User $user, BadgeType $badge)
    {
        $reason = $request->input('revoke_reason', '');

        $user->badges()->updateExistingPivot($badge->id, [
            'status'        => 'revoked',
            'revoked_at'    => now(),
            'revoke_reason' => $reason,
        ]);

        return back()->with('success', 'Badge revoked from ' . $user->name . '.');
    }

    /* ============================================================
       BADGE REQUESTS (pending)
       ============================================================ */

    public function requests(Request $request)
    {
        $query = User::whereHas('badges', fn ($q) => $q->where('user_badges.status', 'pending'))
            ->with(['badges' => fn ($q) => $q->wherePivot('status', 'pending')]);

        if ($q = $request->input('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->latest()->paginate(25)->withQueryString();

        $pendingCount = \DB::table('user_badges')->where('status', 'pending')->count();

        return view('admin.badges.requests', compact('users', 'pendingCount'));
    }

    public function approveRequest(Request $request, User $user, BadgeType $badge)
    {
        $user->badges()->updateExistingPivot($badge->id, [
            'status'     => 'active',
            'granted_by' => auth()->id(),
            'granted_at' => now(),
            'admin_note' => $request->input('admin_note'),
        ]);

        return back()->with('success', $badge->name . ' badge approved for ' . $user->name . '.');
    }

    public function rejectRequest(Request $request, User $user, BadgeType $badge)
    {
        $user->badges()->updateExistingPivot($badge->id, [
            'status'        => 'revoked',
            'revoked_at'    => now(),
            'revoke_reason' => $request->input('revoke_reason', 'Request denied by admin'),
        ]);

        return back()->with('success', $badge->name . ' badge request rejected for ' . $user->name . '.');
    }
}
