<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Listing;
use App\Models\Notification;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $user->receivedInquiries()->where('status', 'unread')->update(['status' => 'read']);

        return view('account.inquiries.index', [
            'receivedInquiries' => $user->receivedInquiries()->with(['listing', 'user'])->latest()->paginate(12, ['*'], 'received'),
            'sentInquiries' => $user->sentInquiries()->with(['listing', 'seller'])->latest()->paginate(12, ['*'], 'sent'),
        ]);
    }

    public function store(StoreInquiryRequest $request, Listing $listing)
    {
        if ($request->user()?->id === $listing->user_id) {
            return back()->with('error', 'You cannot send an inquiry to your own listing.');
        }

        $inquiry = $listing->inquiries()->create([
            'user_id' => $request->user()?->id,
            'seller_id' => $listing->user_id,
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone_number' => $request->string('phone_number')->toString() ?: null,
            'message' => $request->string('message')->toString(),
        ]);

        Notification::query()->create([
            'user_id' => $listing->user_id,
            'type' => 'inquiry',
            'title' => 'New inquiry on '.$listing->title,
            'body' => $inquiry->name.' sent a message about your listing.',
            'action_url' => route('account.inquiries.index'),
        ]);

        return back()->with('status', 'Your inquiry has been sent to the seller.');
    }
}
