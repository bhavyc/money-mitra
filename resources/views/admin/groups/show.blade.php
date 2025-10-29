<!DOCTYPE html>
<html>
<head>
    <title>Group Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.groups.index') }}" class="btn btn-secondary">← Back to All Groups</a>
        <form action="{{ route('admin.groups.destroy', $group->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this group and all its expenses?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Group</button>
        </form>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <!-- Group Summary Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h4>{{ $group->name }}</h4>
                    <a href="{{ route('admin.groups.edit', $group->id) }}" class="btn btn-sm btn-outline-light">Edit</a>
                </div>
                <div class="card-body">
                    <p><strong><i class="bi bi-person-fill"></i> Creator:</strong> {{ $group->creator->name ?? 'N/A' }}</p>
                    <p><strong><i class="bi bi-tag-fill"></i> Category:</strong> {{ ucfirst($group->category) }}</p>
                    <p><strong><i class="bi bi-wallet-fill"></i> Type:</strong> 
                        @if($group->is_communal)
                            <span class="badge bg-success">Communal</span> (Shared Fund)
                        @else
                            <span class="badge bg-secondary">Standard</span> (Individual Splitting)
                        @endif
                    </p>
                    <p><strong><i class="bi bi-clock-history"></i> Lifespan:</strong> 
                        @if($group->permanent)
                            <span class="badge bg-primary">Permanent</span>
                        @else
                            <span class="badge bg-warning text-dark">Temporary</span>
                        @endif
                    </p>
                    @if($group->description)<p><strong><i class="bi bi-card-text"></i> Description:</strong> {{ $group->description }}</p>@endif
                </div>
            </div>

            <!-- Financial Summary Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header"><h5><i class="bi bi-graph-up"></i> Financial Summary</h5></div>
                <div class="card-body">
                    <p><strong>Budget:</strong> ₹{{ number_format($group->budget, 2) }}</p>
                    <p><strong>Total Spent:</strong> <span class="text-danger">₹{{ number_format($totalSpent, 2) }}</span></p>
                    <hr>
                    <h5 class="fw-bold">Budget Left: <span class="{{ $budgetLeft < 0 ? 'text-danger' : 'text-success' }}">₹{{ number_format($budgetLeft, 2) }}</span></h5>
                </div>
            </div>

            <!-- Members Card -->
            <div class="card shadow-sm">
                <div class="card-header"><h5><i class="bi bi-people-fill"></i> Members ({{ $group->users->count() }})</h5></div>
                <ul class="list-group list-group-flush">
                    @forelse($group->users as $user)
                        <li class="list-group-item">{{ $user->name }}</li>
                    @empty
                        <li class="list-group-item">No members in this group.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        
        <div class="col-lg-8">
            <!-- Expenses Card -->
            <div class="card shadow-sm">
                <div class="card-header"><h5><i class="bi bi-receipt"></i> Expenses in this Group</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Amount (₹)</th>
                                    <th>Paid By</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($group->expenses as $expense)
                                <tr>
                                    <td>{{ $expense->description }}</td>
                                    <td>{{ number_format($expense->amount, 2) }}</td>
                                    <td>{{ $expense->user->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center p-4">No expenses recorded in this group yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>