<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    // --- UPDATE THIS LINE ---
    protected $fillable = ['sender_id', 'receiver_id', 'message', 'support_ticket_id'];

    public function sender() {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver() {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // --- ADD THIS RELATIONSHIP ---
    public function supportTicket()
    {
        return $this->belongsTo(SupportTicket::class);
    }
}