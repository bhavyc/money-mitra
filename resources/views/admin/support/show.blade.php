<!DOCTYPE html>
<html>
<head>
<title>Ticket: {{ $ticket->subject }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
.chat-container { max-height: 500px; overflow-y: auto; }
.message-bubble { border-radius: 20px; padding: 10px 15px; max-width: 75%; }
.user-msg { background-color: #e9ecef; }
.admin-msg { background-color: #d1e7dd; }
</style>
</head>
<body class="p-4 bg-light">
<div class="container">
<div class="d-flex justify-content-between align-items-center mb-3">
<a href="{{ route('admin.support.index') }}" class="btn btn-secondary">← Back to All Tickets</a>
@if($ticket->status != 'closed')
<form action="{{ route('admin.support.close', $ticket->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to close this ticket?')">
@csrf
<button type="submit" class="btn btn-warning">Close Ticket</button>
</form>
@endif
</div>

<div class="card shadow-sm">
<div class="card-header">
<h5 class="mb-0">Ticket #{{ $ticket->id }}: {{ $ticket->subject }}</h5>
<small>From: {{ $ticket->user->name }} | Status: <strong>{{ ucfirst($ticket->status) }}</strong></small>
</div>
<div class="card-body chat-container" id="chat-box">
@foreach($ticket->messages as $message)
@php
$isAdminMessage = $message->sender_id == Auth::guard('admin')->id();
@endphp
<div class="d-flex mb-3 {{ $isAdminMessage ? 'justify-content-end' : 'justify-content-start' }}">
<div class="message-bubble {{ $isAdminMessage ? 'admin-msg' : 'user-msg' }}">
{{ $message->message }}
<div class="text-muted" style="font-size: 0.75rem;">
{{ $message->created_at->format('d M, h:i A') }}
</div>
</div>
</div>
@endforeach
</div>

@if($ticket->status != 'closed')
<div class="card-footer">
<form action="{{ route('admin.support.reply', $ticket->id) }}" method="POST">
@csrf
<div class="input-group">
<textarea name="message" class="form-control" placeholder="Type your reply..." rows="2" required></textarea>
<button class="btn btn-success" type="submit">
<i class="bi bi-send-fill"></i> Send Reply
</button>
</div>
</form>
</div>
@else
<div class="card-footer text-center text-muted">
This ticket is closed.
</div>
@endif
</div>
</div>
<script>
// Scroll to the bottom of the chat box
const chatBox = document.getElementById('chat-box');
chatBox.scrollTop = chatBox.scrollHeight;
</script>
</body>
</html>