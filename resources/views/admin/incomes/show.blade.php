<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Income Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Income: <span class="text-success">{{ $income->source }}</span></h2>
        <a href="{{ route('admin.incomes.index') }}" class="btn btn-secondary">← Back to All Incomes</a>
    </div>

    <div class="card">
        <div class="card-header"><h4>Income Details</h4></div>
        <div class="card-body">
            <p><strong>User:</strong> {{ $income->user->name ?? 'N/A' }}</p>
            <p><strong>Source of Income:</strong> {{ $income->source }}</p>
            <p><strong>Amount:</strong> <span class="h5">₹{{ number_format($income->amount, 2) }}</span></p>
            <p><strong>Income Date:</strong> {{ $income->income_date->format('d M Y') }}</p>
            <p><strong>Notes:</strong> {{ $income->notes ?? 'N/A' }}</p>
            @if($income->loan)
                <p><strong>Related Loan:</strong> <a href="{{ route('admin.loans.show', $income->loan->id) }}">Loan to/from {{ $income->loan->party_name }} (ID: {{ $income->loan_id }})</a></p>
            @endif
        </div>
    </div>
</div>
</body>
</html>