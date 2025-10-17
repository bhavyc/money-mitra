<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    /**
     * Get a list of all tickets for the authenticated user.
     */
    public function index()
    {
        $tickets = SupportTicket::where('user_id', Auth::id())
            ->with('user') // Eager load user details
            ->latest() // Order by most recently created
            ->get();

        return response()->json(['success' => true, 'tickets' => $tickets]);
    }

    /**
     * Create a new support ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|min:5|max:255',
            'initial_message' => 'required|string|min:10',
        ]);

        $ticket = SupportTicket::create([
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'status' => 'open',
        ]);
        
        // Find an admin user (we assume user with ID 1 is the admin for now)
        // In a real app, you would have a more robust way to assign tickets.
        $admin = \App\Models\User::find(9);
        if (!$admin) {
             return response()->json(['success' => false, 'message' => 'No admin user configured.'], 500);
        }

        // Create the first message for the ticket
        $ticket->messages()->create([
            'support_ticket_id' => $ticket->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $admin->id, // Sending the message to the admin
            'message' => $validated['initial_message'],
        ]);

        return response()->json(['success' => true, 'message' => 'Support ticket created.', 'ticket' => $ticket], 201);
    }

    /**
     * Show a single ticket and all of its messages.
     */
    public function show(SupportTicket $ticket)
    {
        // Authorization check
        if ($ticket->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Eager load the messages with the ticket
        $ticket->load('messages.sender');

        return response()->json(['success' => true, 'ticket' => $ticket]);
    }
}