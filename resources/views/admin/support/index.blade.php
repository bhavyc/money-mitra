<!DOCTYPE html>
<html>
<head>
<title>Support Tickets</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container-fluid">
<div class="d-flex justify-content-between align-items-center mb-4">
<h2 class="text-dark"><i class="bi bi-headset"></i> Support Tickets</h2>
<a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-3 shadow-sm">
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead class="table-dark">
<tr>
<th>User</th>
<th>Subject</th>
<th>Status</th>
<th>Last Message</th>
<th>Last Updated</th>
<!-- <th>Actions</th> -->
</tr>
</thead>
<tbody>
@forelse($tickets as $ticket)
@php
// Aapke model mein 'latestMessage' accessor hai, hum use yahan use karenge
$latestMessage = $ticket->latestMessage;
@endphp
<tr>
<td>{{ $ticket->user->name ?? 'N/A' }}</td>
<td>{{ $ticket->subject }}</td>
<td>
@if($ticket->status == 'open') <span class="badge bg-danger">Open</span>
@elseif($ticket->status == 'pending_user_reply') <span class="badge bg-success">Answered</span>
@elseif($ticket->status == 'closed') <span class="badge bg-secondary">Closed</span>
@else <span class="badge bg-warning">{{ ucfirst($ticket->status) }}</span>
@endif
</td>
<td>
<small class="text-muted">{{ Str::limit($latestMessage->message ?? 'No messages yet.', 50) }}</small>
</td>
<td>{{ $ticket->updated_at->diffForHumans() }}</td>
<!-- <td>
<a href="{{ route('admin.support.show', $ticket->id) }}" class="btn btn-sm btn-primary">
<i class="bi bi-chat-dots-fill"></i> View & Reply
</a>
</td> -->
</tr>
@empty
<tr>
<td colspan="6" class="text-center p-4">No support tickets found.</td>
</tr>
@endforelse
</tbody>
</table>
<div class="mt-3">{{ $tickets->links() }}</div>
</div>
</div>
</div>
</body>
</html>