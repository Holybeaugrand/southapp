<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function welcome()
    {
        return view('public.welcome');
    }

    public function helpSafety()
    {
        return view('public.help-safety');
    }

    public function about()
    {
        return view('public.about');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:1200'],
        ]);

        return back()->with('status', 'Thanks for reaching out. We will review your message shortly.');
    }

    public function offline()
    {
        return view('public.offline');
    }
}
