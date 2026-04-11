<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        $user = request()->user();

        $user->marketplaceNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return view('account.notifications.index', [
            'notifications' => $user->marketplaceNotifications()->latest()->paginate(15)->withQueryString(),
        ]);
    }
}
