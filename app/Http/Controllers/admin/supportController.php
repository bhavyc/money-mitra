<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;
class supportController extends Controller
{
    public function index()
{
// 'user' aur 'messages' ko pehle se load karlo
// 'with('messages')' se hum latest message aasaani se nikal paayenge
$tickets = SupportTicket::with(['user', 'messages'])
->latest() // Sabse naye tickets upar
->paginate(20);

return view('admin.support.index', compact('tickets'));
}

/**
* Display the specified ticket and its conversation.
*/
public function show(SupportTicket $ticket)
{
// Ticket ke saare messages ko 'sender' ke saath load karlo
$ticket->load('messages.sender');

return view('admin.support.show', compact('ticket'));
}

/**
* Store a reply from the admin to a support ticket.
*/
public function reply(Request $request, SupportTicket $ticket)
{
$request->validate(['message' => 'required|string|max:2000']);

// Admin (sender) aur User (receiver) ko identify karo
$adminId = Auth::guard('admin')->id();
$userId = $ticket->user_id;

// Message create karo
$ticket->messages()->create([
'sender_id' => $adminId,
'receiver_id' => $userId,
'message' => $request->message,
]);

// Ticket ka status update karo
$ticket->status = 'pending_user_reply'; // Ya aap 'answered' bhi rakh sakte hain
$ticket->save();

return back()->with('success', 'Your reply has been sent.');
}

/**
* Close a support ticket.
*/
public function close(SupportTicket $ticket)
{
$ticket->status = 'closed';
$ticket->save();

return redirect()->route('admin.support.index')->with('success', 'Ticket has been closed.');
}
}
