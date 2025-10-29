<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Expense: <span class="text-primary">{{ $expense->description }}</span></h2>
        <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">← Back to All Expenses</a>
    </div>

    <div class="card">
        <div class="card-header"><h4>Expense Overview</h4></div>
        <div class="card-body">
            <p><strong>Description:</strong> {{ $expense->description }}</p>
            <p><strong>Amount:</strong> <span class="h5">₹{{ number_format($expense->amount, 2) }}</span></p>
            <p><strong>Paid By:</strong> {{ $expense->user->name ?? 'N/A' }}</p>
            <p><strong>Group:</strong> {{ $expense->group->name ?? 'Personal Expense' }}</p>
            <p><strong>Category:</strong> {{ $expense->category }}</p>
            <p><strong>Status:</strong> {{ ucfirst($expense->status) }}</p>
        </div>
        @if($expense->splits->count() > 0)
        <div class="card-footer">
            <h5>Split Details</h5>
            <ul class="list-group">
                @foreach($expense->splits as $split)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $split->user->name ?? 'N/A' }}</span>
                    <span class="badge bg-{{ $split->type === 'lent' ? 'success' : 'warning text-dark' }}">
                        {{ ucfirst($split->type) }} ₹{{ number_format($split->amount, 2) }}
                    </span>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
</body>
</html> 

 
 