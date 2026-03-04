<?php

namespace App\Http\Controllers;

use App\Models\HomeInquiry;
use Illuminate\Http\Request;

class HomeInquiryController extends Controller
{
    /**
     * Store a new help inquiry from the public home page.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ], [
            'name.required'    => 'Please enter your name.',
            'email.required'   => 'Please enter your email address.',
            'email.email'      => 'Please enter a valid email address.',
            'subject.required' => 'Please enter a subject.',
            'message.required' => 'Please enter your message.',
        ]);

        HomeInquiry::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'status'     => 'new',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()
            ->with('inquiry_success', 'Thank you! Your message has been sent. Our team will get back to you shortly.')
            ->withFragment('help');
    }
}
