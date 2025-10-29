<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Investment Details: {{ $investment->investment_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Investment: <span class="text-info">{{ $investment->investment_name }}</span></h2>
        <a href="{{ route('admin.investments.index') }}" class="btn btn-secondary">← Back to All Investments</a>
    </div>

    <!-- Common Details -->
    <div class="card mb-4">
        <div class="card-header"><h4>Common Details</h4></div>
        <div class="card-body">
            <p><strong>User:</strong> {{ $investment->user->name ?? 'N/A' }}</p>
            <p><strong>Investment Date:</strong> {{ $investment->investment_date->format('d M Y') }}</p>
            <p><strong>Type:</strong> <span class="badge bg-info">{{ $investment->type }}</span></p>
            <p><strong>Notes:</strong> {{ $investment->notes ?? 'N/A' }}</p>
        </div>
    </div>

    <!-- Type-Specific Details -->
    <div class="card">
        <div class="card-header"><h4>Specific Details</h4></div>
        <div class="card-body">
            @if($investment->type == 'stocks')
                <p><strong>Stock Symbol:</strong> {{ $investment->stock_symbol }}</p>
                <p><strong>Number of Shares:</strong> {{ $investment->number_of_shares }}</p>
                <p><strong>Purchase Price per Share:</strong> ₹{{ number_format($investment->purchase_price_per_share, 2) }}</p>
                <p><strong>Current Price per Share:</strong> ₹{{ number_format($investment->current_price_per_share, 2) }}</p>

            @elseif($investment->type == 'fixedDeposit')
                <p><strong>Bank Name:</strong> {{ $investment->bank_name }}</p>
                <p><strong>Principal Amount:</strong> ₹{{ number_format($investment->principal_amount, 2) }}</p>
                <p><strong>Interest Rate:</strong> {{ $investment->interest_rate }}%</p>
                <p><strong>Tenure:</strong> {{ $investment->tenure_months }} months</p>
                <p><strong>Maturity Date:</strong> {{ $investment->maturity_date ? $investment->maturity_date->format('d M Y') : 'N/A' }}</p>

            @elseif($investment->type == 'gold')
                <p><strong>Gold Type:</strong> {{ $investment->gold_type }}</p>
                <p><strong>Weight:</strong> {{ $investment->weight_in_grams }} grams</p>
                <p><strong>Purchase Rate per Gram:</strong> ₹{{ number_format($investment->purchase_rate_per_gram, 2) }}</p>
            
            @elseif($investment->type == 'others')
                <p><strong>Amount Invested:</strong> ₹{{ number_format($investment->amount, 2) }}</p>
                <p><strong>Current Value:</strong> ₹{{ number_format($investment->current_value, 2) }}</p>

            @else
                <p>Details for this investment type are not yet configured in this view.</p>
            @endif
        </div>
    </div>
</div>
</body>
</html>