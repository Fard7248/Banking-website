<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::where('user_id', auth()->id())->latest()->paginate(10);
        return view('support.index', compact('tickets'));
    }

    public function create()
    {
        return view('support.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required',
            'priority' => 'required|in:low,medium,high',
            'attachment' => 'nullable|image|max:2048'
        ]);

        $ticket = new SupportTicket();
        $ticket->user_id = auth()->id();
        $ticket->subject = $request->subject;
        $ticket->message = $request->message;
        $ticket->priority = $request->priority;
        $ticket->status = 'open';

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('support_attachments', 'public');
            $ticket->attachment = $path;
        }

        $ticket->save();

        return redirect()->route('support.index')->with('success', 'Support ticket created successfully. Our team will contact you shortly.');
    }
}
