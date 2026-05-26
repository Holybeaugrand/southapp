<?php

namespace App\Http\Controllers;

use App\Models\BadgeType;
use App\Models\OtpSetting;
use App\Models\Page;
use App\Models\SellerProfile;
use App\Services\Otp\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $activeListings = $user->listings()->where('status', 'active')->count();
        $totalViews = $user->listings()->sum('views_count');
        $totalFavorites = $user->listings()->withCount('favorites')->get()->sum('favorites_count');
        $unreadInquiries = $user->inquiriesReceived()->where('is_read', false)->count();

        $recentListings = $user->listings()
            ->with(['images', 'city'])
            ->latest()
            ->take(5)
            ->get();

        return view('account.dashboard', compact(
            'user', 'activeListings', 'totalViews', 'totalFavorites',
            'unreadInquiries', 'recentListings'
        ));
    }

    public function listings(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = auth()->user()->listings()->with(['images', 'city', 'category']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $listings = $query->latest()->paginate(20);

        return view('account.listings', compact('listings', 'status'));
    }

    public function profile()
    {
        $user = auth()->user();
        $user->load('sellerProfile.city');
        $cities = \App\Models\City::where('is_active', true)->orderBy('name')->get();

        return view('account.profile', compact('user', 'cities'));
    }

    public function updateProfile(Request $request, OtpService $otp)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'business_name' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'whatsapp' => 'nullable|string|max:20',
            'seller_phone' => 'nullable|string|max:20',
            'city_id' => 'nullable|exists:cities,id',
            'location_detail' => 'nullable|string|max:255',
        ]);

        $newPhone = trim((string) $request->input('phone'));
        $normalizedPhone = $newPhone !== '' ? $newPhone : null;
        $needsPhoneOtp = OtpSetting::isEnabled() && filled($normalizedPhone) && $normalizedPhone !== $user->phone;
        $phoneVerifiedAt = $user->phone_verified_at;

        if ($normalizedPhone !== $user->phone) {
            $phoneVerifiedAt = filled($normalizedPhone)
                ? (OtpSetting::isEnabled() ? $user->phone_verified_at : now())
                : null;
        }

        $user->update([
            'name' => $request->input('name'),
            'phone' => $needsPhoneOtp ? $user->phone : $normalizedPhone,
            'phone_verified_at' => $needsPhoneOtp ? $user->phone_verified_at : $phoneVerifiedAt,
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->update(['avatar' => $request->file('avatar')->store('avatars', 'public')]);
        }

        $profileData = [
            'business_name' => $request->business_name,
            'bio' => $request->bio,
            'whatsapp' => $request->whatsapp,
            'phone' => $request->seller_phone,
            'city_id' => $request->city_id,
            'location_detail' => $request->location_detail,
        ];

        $user->sellerProfile
            ? $user->sellerProfile->update($profileData)
            : $user->sellerProfile()->create($profileData);

        if ($needsPhoneOtp) {
            $result = $otp->issue($user->fresh(), 'phone_update', [
                'phone' => $normalizedPhone,
                'destination' => $normalizedPhone,
                'next_url' => route('account.profile'),
                'fallback_url' => route('account.profile'),
                'fallback_label' => 'Back to profile',
                'message' => 'We sent a verification code to your new phone number.',
            ]);

            if (! $result['delivered']) {
                return redirect()->route('otp.show')->with('error', 'Your phone verification code could not be delivered right now. You can resend it from the verification screen.');
            }

            return redirect()->route('otp.show')->with('success', 'We sent a verification code to your new phone number.');
        }

        return back()->with('success', 'Profile updated!');
    }

    public function favorites()
    {
        $listings = auth()->user()->favoritedListings()
            ->with(['images', 'city', 'category'])
            ->where('status', 'active')
            ->latest('favorites.created_at')
            ->paginate(20);

        return view('account.favorites', compact('listings'));
    }

    public function inquiries()
    {
        $received = auth()->user()->inquiriesReceived()
            ->with(['sender', 'listing.images'])
            ->latest()
            ->paginate(20);

        return view('account.inquiries', compact('received'));
    }

    public function notifications()
    {
        $notifications = auth()->user()->appNotifications()
            ->latest()
            ->paginate(30);

        return view('account.notifications', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        auth()->user()->appNotifications()->where('id', $id)->update(['is_read' => true]);
        return back();
    }

    public function settings()
    {
        $legalPageTypes = ['privacy', 'terms', 'help', 'faq'];
        $legalPages = Page::published()
            ->whereIn('page_type', $legalPageTypes)
            ->orderBy('nav_order')
            ->get()
            ->sortBy(fn($p) => array_search($p->page_type, $legalPageTypes))
            ->values();

        return view('account.settings', compact('legalPages'));
    }

    public function sendEmailVerification(Request $request, OtpService $otp)
    {
        $user = $request->user();

        if ($user->email_verified_at) {
            return back()->with('success', 'Your email address is already verified.');
        }

        if (! OtpSetting::isEnabled()) {
            return back()->with('error', 'Email verification codes are currently disabled.');
        }

        $result = $otp->issue($user, 'email_verification', [
            'email' => $user->email,
            'next_url' => route('account.settings'),
            'fallback_url' => route('account.settings'),
            'fallback_label' => 'Back to settings',
            'message' => 'We sent a verification code to your email address.',
        ]);

        if (! $result['delivered']) {
            return redirect()->route('otp.show')->with('error', 'The verification code could not be delivered. You can resend it from the verification screen.');
        }

        return redirect()->route('otp.show')->with('success', 'We sent a verification code to your email address.');
    }

    public function sendPhoneVerification(Request $request, OtpService $otp)
    {
        $user = $request->user();

        if (! filled($user->phone)) {
            return back()->with('error', 'Add a phone number first.');
        }

        if ($user->phone_verified_at) {
            return back()->with('success', 'Your phone number is already verified.');
        }

        if (! OtpSetting::isEnabled()) {
            return back()->with('error', 'Phone verification codes are currently disabled.');
        }

        $result = $otp->issue($user, 'phone_verification', [
            'phone' => $user->phone,
            'destination' => $user->phone,
            'next_url' => route('account.settings'),
            'fallback_url' => route('account.settings'),
            'fallback_label' => 'Back to settings',
            'message' => 'We sent a verification code to your phone number.',
        ]);

        if (! $result['delivered']) {
            return redirect()->route('otp.show')->with('error', 'The verification code could not be delivered. You can resend it from the verification screen.');
        }

        return redirect()->route('otp.show')->with('success', 'We sent a verification code to your phone number.');
    }

    public function updatePassword(Request $request, OtpService $otp)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        if (! OtpSetting::isEnabled()) {
            auth()->user()->update(['password' => Hash::make($request->password)]);
            $request->session()->regenerateToken();

            return back()->with('success', 'Password updated!');
        }

        $request->session()->put('otp.pending_password_hash', Hash::make($request->password));

        $result = $otp->issue(auth()->user(), 'password_update', [
            'next_url' => route('account.settings'),
            'fallback_url' => route('account.settings'),
            'fallback_label' => 'Back to settings',
            'message' => 'We sent a confirmation code to secure your password change.',
        ]);

        if (! $result['delivered']) {
            return redirect()->route('otp.show')->with('error', 'The confirmation code could not be delivered. You can resend it from the verification screen.');
        }

        return redirect()->route('otp.show')->with('success', 'We sent a confirmation code to secure your password change.');
    }

    public function badges()
    {
        $user = auth()->user();
        $user->load('badges');

        $badgeTypes = BadgeType::where('is_active', true)
            ->where('is_public', true)
            ->orderByDesc('priority')
            ->get();

        return view('account.badges', compact('user', 'badgeTypes'));
    }

    public function requestBadge(Request $request)
    {
        $request->validate([
            'badge_type_id' => 'required|exists:badge_types,id',
            'request_note'  => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();
        $badgeType = BadgeType::findOrFail($request->badge_type_id);

        if (! $badgeType->is_active || ! $badgeType->is_public) {
            return back()->with('error', 'This badge is not available for requests.');
        }

        $existing = $user->badges()->where('badge_type_id', $badgeType->id)->first();

        if ($existing) {
            if ($existing->pivot->status === 'active') {
                return back()->with('error', 'You already have this badge.');
            }
            if ($existing->pivot->status === 'pending') {
                return back()->with('error', 'You already have a pending request for this badge.');
            }
            // Re-request (previously revoked)
            $user->badges()->updateExistingPivot($badgeType->id, [
                'status'       => 'pending',
                'request_note' => $request->request_note,
                'requested_at' => now(),
                'revoke_reason' => null,
                'revoked_at'   => null,
            ]);
        } else {
            $user->badges()->attach($badgeType->id, [
                'status'       => 'pending',
                'request_note' => $request->request_note,
                'requested_at' => now(),
            ]);
        }

        return back()->with('success', 'Badge request submitted! An admin will review it shortly.');
    }
}
