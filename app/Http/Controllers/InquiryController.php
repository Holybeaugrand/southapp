<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Listing;
use Illuminate\Http\Request;
use App\Services\Notifications\NotificationCenter;

class InquiryController extends Controller
{
    public function store(Request $request, Listing $listing, NotificationCenter $notifications)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        Inquiry::create([
            'listing_id' => $listing->id,
            'sender_id' => auth()->id(),
            'receiver_id' => $listing->user_id,
            'message' => $request->message,
        ]);

        $notifications->create($listing->user, [
            'type' => 'inquiry',
            'title' => 'New inquiry',
            'body' => auth()->user()->name . ' sent a message about "' . $listing->title . '"',
            'action_url' => parse_url(route('account.notifications'), PHP_URL_PATH),
            'meta' => [
                'icon' => 'bi-chat-dots',
                'tone' => 'red',
                'action_label' => 'View message',
            ],
        ]);

        return back()->with('success', 'Message sent to the seller!');
    }

    public function markRead(Inquiry $inquiry)
    {
        if (auth()->id() === $inquiry->receiver_id) {
            $inquiry->update(['is_read' => true]);
        }
        return back();
    }
}
