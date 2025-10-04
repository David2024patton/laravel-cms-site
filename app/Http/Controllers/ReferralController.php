<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReferralController extends Controller
{
    /**
     * Display the referral page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('pages.referral');
    }

    /**
     * Store a new referral.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'your_name' => 'required|string|max:255',
            'your_email' => 'required|email|max:255',
            'your_phone' => 'nullable|string|max:20',
            'friend_name' => 'required|string|max:255',
            'friend_email' => 'required|email|max:255',
            'friend_phone' => 'nullable|string|max:20',
            'message' => 'nullable|string',
        ]);

        // In a real application, you would store the referral in a database
        // and/or send an email to the referred friend

        return redirect()->route('referral')->with('success', 'Your referral has been submitted successfully!');
    }
}





