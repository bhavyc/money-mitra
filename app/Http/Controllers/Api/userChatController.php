<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\SupportTicket; // <-- Add this
use Illuminate\Support\Facades\Auth;

class userChatController extends Controller
{
    /**
     * This method is now handled by SupportTicketController@show
     * We can remove or leave it, but it won't be used by the app anymore.
     * For cleanup, it's best to remove it.
     */
    // public function fetchUserMessages($adminId) { ... }

    /**
     * Send a new message to a specific support ticket.
     */
    public function sendMessage(Request $request, SupportTicket $ticket)
    {
        // Authorization check: ensure user owns the ticket
        if ($ticket->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'message' => 'required|string|max:2000'
        ]);
        
        // Find the admin (assuming ID 1)
        $admin = \App\Models\User::find(5);
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'No admin user configured.'], 500);
        }

        $message = $ticket->messages()->create([
            'support_ticket_id' => $ticket->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $admin->id,
            'message' => $validated['message'],
        ]);
        
        // When a user replies, we can change the status back to 'open'
        if ($ticket->status !== 'open') {
            $ticket->status = 'open';
            $ticket->save();
        }

        return response()->json([
            'success' => true, 
            'message' => 'Message sent.', 
            'chat_message' => $message // Use a different key to avoid conflicts
        ]);
    }
}