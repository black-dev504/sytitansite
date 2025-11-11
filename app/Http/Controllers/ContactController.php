<?php

namespace App\Http\Controllers;

use App\Notifications\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:255',
            'consent' => 'required|accepted',
        ]);

        // Send to admin team
        Notification::route('mail', config('app.organization.email'))
            ->notify(new ContactMail($validated));

        return back()->with('success', 'Thank you! Your message has been sent.');
    }

}
