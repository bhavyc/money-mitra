<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Details: {{ $user->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">User Details: <span class="text-primary">{{ $user->name }}</span></h2>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">← Back to All Users</a>
    </div>

    <!-- User Profile Card -->
    <div class="card mb-4">
        <div class="card-header">
            <h4>Profile Information</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Phone:</strong> {{ $user->phone_number ?? 'N/A' }}</p>
                    <p><strong>Date of Birth:</strong> {{ $user->dob ? $user->dob->format('d M Y') : 'N/A' }}</p>
                    <p><strong>Gender:</strong> {{ $user->gender ?? 'N/A' }}</p>
                    <p><strong>Occupation:</strong> {{ $user->occupation ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Country:</strong> {{ $user->country ?? 'N/A' }}</p>
                    <p><strong>City:</strong> {{ $user->city ?? 'N/A' }}</p>
                    <p><strong>Financial Goal:</strong> {{ $user->financial_goal ?? 'N/A' }}</p>
                 
                </div>
            </div>
        </div>
    </div>
    
    <!-- Financial Summary -->
    <div class="card mb-4">
        <div class="card-header"><h4>Financial Summary</h4></div>
        <div class="card-body row text-center">
            <div class="col"><h5>Personal Budget</h5><p class="h4">₹{{ number_format($personalBudget, 2) }}</p></div>
            <div class="col"><h5>Total Spent</h5><p class="h4 text-danger">₹{{ number_format($totalSpent, 2) }}</p></div>
            <div class="col"><h5>Lent Total</h5><p class="h4 text-success">₹{{ number_format($user->lent_total, 2) }}</p></div>
            <div class="col"><h5>Owed Total</h5><p class="h4 text-warning">₹{{ number_format($user->owed_total, 2) }}</p></div>
        </div>
    </div>

    <!-- Related Data Tabs -->
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#expenses">Expenses ({{ $user->expenses->count() }})</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#loans">Loans ({{ $user->loans->count() }})</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#investments">Investments ({{ $user->investments->count() }})</a></li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane active" id="expenses">
                    <h5>Expenses</h5>
                    <table class="table table-sm">
                        <thead><tr><th>Description</th><th>Amount</th><th>Date</th><th>Group</th></tr></thead>
                        <tbody>
                            @forelse($user->expenses as $expense)
                            <tr>
                                <td>{{ $expense->description }}</td>
                                <td>₹{{ number_format($expense->amount, 2) }}</td>
                                <td>{{ $expense->expense_date->format('d M Y') }}</td>
                                <td>{{ $expense->group->name ?? 'Personal' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4">No expenses found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Add other tabs for loans, investments etc. similarly -->
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
 