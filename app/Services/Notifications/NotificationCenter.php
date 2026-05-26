<?php

namespace App\Services\Notifications;

use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\PushSubscription;
use App\Models\User;

class NotificationCenter
{
    public function __construct(private readonly WebPushSender $sender)
    {
    }

    public function create(User $user, array $attributes): Notification
    {
        $notification = $user->appNotifications()->create([
            'type' => $attributes['type'] ?? 'system',
            'title' => $attributes['title'],
            'body' => $attributes['body'] ?? null,
            'action_url' => $attributes['action_url'] ?? null,
            'meta' => $attributes['meta'] ?? [],
            'is_read' => $attributes['is_read'] ?? false,
            'read_at' => ! empty($attributes['is_read']) ? now() : null,
        ]);

        $this->dispatchPush($notification);

        return $notification;
    }

    public function dispatchPush(Notification $notification): int
    {
        $preferences = NotificationPreference::forUser($notification->user);

        if (! $preferences->push_enabled || ! $preferences->allowsPushFor($notification) || $preferences->isWithinQuietHours()) {
            return 0;
        }

        $subscriptions = $notification->user->pushSubscriptions()->active()->get();

        if ($subscriptions->isEmpty()) {
            return 0;
        }

        $sent = 0;

        foreach ($subscriptions as $subscription) {
            if ($this->sender->sendWakeUp($subscription)) {
                $sent++;
            }
        }

        if ($sent > 0) {
            $notification->forceFill([
                'delivered_at' => now(),
            ])->save();
        }

        return $sent;
    }
}
