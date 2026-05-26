<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\PushSubscription;
use App\Services\Notifications\PushKeyStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $state = $request->string('state', 'all')->toString();
        $user = $request->user();
        $preferences = NotificationPreference::forUser($user);
        $subscriptions = $user->pushSubscriptions()
            ->orderByDesc('last_seen_at')
            ->orderByDesc('created_at')
            ->get();

        $notifications = $this->notificationsQuery($user, $state)
            ->paginate(20)
            ->withQueryString();

        $stats = $this->stats($user, $preferences, $subscriptions);

        return view('account.notifications', compact(
            'notifications',
            'preferences',
            'subscriptions',
            'stats',
            'state'
        ));
    }

    public function preferences(Request $request)
    {
        $user = $request->user();
        $preferences = NotificationPreference::forUser($user);
        $subscriptions = $user->pushSubscriptions()
            ->orderByDesc('last_seen_at')
            ->orderByDesc('created_at')
            ->get();

        $stats = $this->stats($user, $preferences, $subscriptions);

        return view('account.notification-preferences', compact('preferences', 'subscriptions', 'stats'));
    }

    public function updatePreferences(Request $request)
    {
        $data = $request->validate([
            'push_enabled' => ['required', 'boolean'],
            'sound_enabled' => ['required', 'boolean'],
            'badge_enabled' => ['required', 'boolean'],
            'preview_enabled' => ['required', 'boolean'],
            'inquiry_alerts_enabled' => ['required', 'boolean'],
            'listing_alerts_enabled' => ['required', 'boolean'],
            'system_alerts_enabled' => ['required', 'boolean'],
            'marketing_alerts_enabled' => ['required', 'boolean'],
            'quiet_hours_enabled' => ['required', 'boolean'],
            'quiet_hours_start' => ['nullable', 'required_if:quiet_hours_enabled,1', 'date_format:H:i'],
            'quiet_hours_end' => ['nullable', 'required_if:quiet_hours_enabled,1', 'date_format:H:i'],
        ]);

        $preferences = NotificationPreference::forUser($request->user());
        $preferences->fill($data)->save();

        if (! $preferences->push_enabled) {
            $request->user()->pushSubscriptions()->update([
                'is_active' => false,
            ]);
        }

        $response = back()->with('success', 'Notification preferences updated.');

        if (! $preferences->push_enabled) {
            $response->withCookie(Cookie::forget('sa_push_token'));
        }

        return $response;
    }

    public function summary(Request $request, PushKeyStore $keys)
    {
        $user = $request->user();
        $preferences = NotificationPreference::forUser($user);
        $subscriptions = $user->pushSubscriptions()->active()->get();

        $notifications = $this->notificationsQuery($user, 'all')
            ->limit(10)
            ->get();

        return response()->json([
            'stats' => $this->stats($user, $preferences, $subscriptions),
            'preferences' => $this->preferencesPayload($preferences),
            'subscription_count' => $subscriptions->count(),
            'badge_count' => $preferences->badge_enabled ? $user->appNotifications()->inbox()->unread()->count() : 0,
            'push_enabled' => $preferences->push_enabled,
            'sound_enabled' => $preferences->sound_enabled,
            'preview_enabled' => $preferences->preview_enabled,
            'vapid_public_key' => $keys->publicKey(),
            'notifications' => $notifications->map(fn (Notification $notification) => $this->notificationPayload($notification))->values(),
            'latest_notification_id' => $notifications->first()?->id,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function payload(Request $request)
    {
        $user = $request->user();
        $preferences = NotificationPreference::forUser($user);
        $subscription = $this->currentSubscription($request, $user);
        $notifications = collect();

        if ($subscription) {
            $notifications = $user->appNotifications()
                ->inbox()
                ->where('id', '>', $subscription->last_notification_id ?? 0)
                ->orderBy('id')
                ->limit(5)
                ->get();

            if ($notifications->isNotEmpty()) {
                $subscription->forceFill([
                    'last_notification_id' => $notifications->max('id'),
                    'last_seen_at' => now(),
                ])->save();
            }
        }

        $subscriptions = $user->pushSubscriptions()->active()->get();

        return response()->json([
            'stats' => $this->stats($user, $preferences, $subscriptions),
            'preferences' => $this->preferencesPayload($preferences),
            'subscription_active' => (bool) $subscription,
            'notifications' => $notifications->map(fn (Notification $notification) => $this->notificationPayload($notification))->values(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'subscription' => ['required', 'array'],
            'subscription.endpoint' => ['required', 'url'],
            'subscription.expirationTime' => ['nullable', 'integer'],
            'subscription.keys' => ['required', 'array'],
            'subscription.keys.p256dh' => ['required', 'string', 'max:255'],
            'subscription.keys.auth' => ['required', 'string', 'max:255'],
            'device_name' => ['nullable', 'string', 'max:255'],
            'browser' => ['nullable', 'string', 'max:255'],
            'platform' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $subscriptionData = $data['subscription'];
        $deviceToken = Str::random(64);
        $expiresAt = null;

        if (! empty($subscriptionData['expirationTime'])) {
            $expiresAt = now()->setTimestampMs((int) $subscriptionData['expirationTime']);
        }

        $subscription = PushSubscription::updateOrCreate(
            ['endpoint' => $subscriptionData['endpoint']],
            [
                'user_id' => $user->id,
                'device_token' => $deviceToken,
                'p256dh_key' => $subscriptionData['keys']['p256dh'],
                'auth_key' => $subscriptionData['keys']['auth'],
                'content_encoding' => 'aes128gcm',
                'device_name' => $data['device_name'] ?? null,
                'browser' => $data['browser'] ?? null,
                'platform' => $data['platform'] ?? null,
                'user_agent' => $request->userAgent(),
                'expires_at' => $expiresAt,
                'is_active' => true,
                'last_seen_at' => now(),
                'last_error' => null,
                'last_error_at' => null,
            ]
        );

        return response()->json([
            'message' => 'Device notifications enabled.',
            'subscription_id' => $subscription->id,
            'device_token' => $subscription->device_token,
            'subscription_active' => true,
        ])->withCookie($this->pushTokenCookie($subscription->device_token));
    }

    public function unsubscribe(Request $request)
    {
        $request->validate([
            'endpoint' => ['nullable', 'url'],
        ]);

        $subscription = $this->currentSubscription($request, $request->user());

        if (! $subscription && $request->filled('endpoint')) {
            $subscription = $request->user()->pushSubscriptions()
                ->where('endpoint', $request->string('endpoint')->toString())
                ->first();
        }

        if ($subscription) {
            $subscription->forceFill([
                'is_active' => false,
                'last_seen_at' => now(),
            ])->save();
        }

        return response()->json([
            'message' => 'Device notifications disabled for this browser.',
            'subscription_active' => false,
        ])->withCookie(Cookie::forget('sa_push_token'));
    }

    public function markRead(Request $request, Notification $notification)
    {
        $this->authorizeNotification($request, $notification);

        if (! $notification->is_read) {
            $notification->markRead();
        }

        return $this->respond($request, 'Notification marked as read.', [
            'notification' => $this->notificationPayload($notification->fresh()),
        ]);
    }

    public function archive(Request $request, Notification $notification)
    {
        $this->authorizeNotification($request, $notification);
        $notification->archive();

        return $this->respond($request, 'Notification archived.', [
            'notification' => $this->notificationPayload($notification->fresh()),
        ]);
    }

    public function restore(Request $request, Notification $notification)
    {
        $this->authorizeNotification($request, $notification);
        $notification->restoreFromArchive();

        return $this->respond($request, 'Notification restored.', [
            'notification' => $this->notificationPayload($notification->fresh()),
        ]);
    }

    public function markAllRead(Request $request)
    {
        $request->user()->appNotifications()
            ->inbox()
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return $this->respond($request, 'All notifications marked as read.', [
            'stats' => $this->stats(
                $request->user(),
                NotificationPreference::forUser($request->user()),
                $request->user()->pushSubscriptions()->active()->get()
            ),
        ]);
    }

    public function clear(Request $request)
    {
        $request->user()->appNotifications()
            ->inbox()
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'archived_at' => now(),
            ]);

        return $this->respond($request, 'Inbox cleared.', [
            'stats' => $this->stats(
                $request->user(),
                NotificationPreference::forUser($request->user()),
                $request->user()->pushSubscriptions()->active()->get()
            ),
        ]);
    }

    private function notificationsQuery($user, string $state)
    {
        $query = $user->appNotifications()->latest('id');

        return match ($state) {
            'unread' => $query->inbox()->unread(),
            'archived' => $query->archived(),
            default => $query->inbox(),
        };
    }

    private function stats($user, NotificationPreference $preferences, $subscriptions): array
    {
        return [
            'total_count' => $user->appNotifications()->inbox()->count(),
            'unread_count' => $user->appNotifications()->inbox()->unread()->count(),
            'archived_count' => $user->appNotifications()->archived()->count(),
            'today_count' => $user->appNotifications()->whereDate('created_at', today())->count(),
            'subscription_count' => $subscriptions->count(),
            'active_subscription_count' => $subscriptions->where('is_active', true)->count(),
            'badge_count' => $preferences->badge_enabled ? $user->appNotifications()->inbox()->unread()->count() : 0,
        ];
    }

    private function preferencesPayload(NotificationPreference $preferences): array
    {
        return [
            'push_enabled' => $preferences->push_enabled,
            'sound_enabled' => $preferences->sound_enabled,
            'badge_enabled' => $preferences->badge_enabled,
            'preview_enabled' => $preferences->preview_enabled,
            'inquiry_alerts_enabled' => $preferences->inquiry_alerts_enabled,
            'listing_alerts_enabled' => $preferences->listing_alerts_enabled,
            'system_alerts_enabled' => $preferences->system_alerts_enabled,
            'marketing_alerts_enabled' => $preferences->marketing_alerts_enabled,
            'quiet_hours_enabled' => $preferences->quiet_hours_enabled,
            'quiet_hours_start' => $preferences->quiet_hours_start,
            'quiet_hours_end' => $preferences->quiet_hours_end,
        ];
    }

    private function notificationPayload(Notification $notification): array
    {
        return [
            'id' => $notification->id,
            'type' => $notification->type,
            'title' => $notification->title,
            'body' => $notification->body,
            'action_url' => $notification->action_url,
            'icon' => $notification->icon,
            'tone' => $notification->tone,
            'state' => $notification->is_archived ? 'archived' : ($notification->is_read ? 'read' : 'unread'),
            'state_label' => $notification->state_label,
            'action_label' => $notification->action_label,
            'is_read' => $notification->is_read,
            'is_archived' => $notification->is_archived,
            'created_at' => $notification->created_at?->toIso8601String(),
            'created_at_human' => $notification->created_at?->diffForHumans(short: true),
            'read_at' => $notification->read_at?->toIso8601String(),
            'archived_at' => $notification->archived_at?->toIso8601String(),
        ];
    }

    private function currentSubscription(Request $request, $user): ?PushSubscription
    {
        $token = $request->cookie('sa_push_token');

        if (! $token) {
            return null;
        }

        return $user->pushSubscriptions()
            ->active()
            ->where('device_token', $token)
            ->first();
    }

    private function pushTokenCookie(string $token)
    {
        return Cookie::make(
            'sa_push_token',
            $token,
            60 * 24 * 365,
            '/',
            null,
            request()->isSecure(),
            true,
            false,
            'lax'
        );
    }

    private function authorizeNotification(Request $request, Notification $notification): void
    {
        abort_unless($notification->user_id === $request->user()->id, 403);
    }

    private function respond(Request $request, string $message, array $payload = [])
    {
        if ($request->expectsJson()) {
            return response()->json(array_merge([
                'message' => $message,
            ], $payload));
        }

        return back()->with('success', $message);
    }
}
