<!DOCTYPE html>
<html>
<head>
    <title>Edit Investment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 800px;">
        <h2 class="mb-4">Edit Investment: {{ $investment->investment_name }}</h2>
       <form action="{{ route('admin.investments.update', ['investment' => $investment->id]) }}" method="POST">
            @csrf
            @method('PUT')
            
            {{-- Common Fields --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-select" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $investment->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Investment Type</label>
                    <input type="text" class="form-control" value="{{ $investment->type }}" readonly>
                    <input type="hidden" name="type" value="{{ $investment->type }}">
                </div>
            </div>
            <div class="mb-3"><label class="form-label">Investment Name</label><input type="text" name="investment_name" class="form-control" value="{{ $investment->investment_name }}" required></div>
            <div class="mb-3"><label class="form-label">Investment Date</label><input type="date" name="investment_date" class="form-control" value="{{ $investment->investment_date->format('Y-m-d') }}" required></div>
            <hr>

            {{-- Type-Specific Fields --}}
            @if($investment->type == 'stocks')
                <h5>Stock Details</h5>
                <div class="row">
                    <div class="col-md-4 mb-3"><label>Stock Symbol</label><input type="text" name="stock_symbol" class="form-control" value="{{ $investment->stock_symbol }}" required></div>
                    <div class="col-md-4 mb-3"><label>Number of Shares</label><input type="number" name="number_of_shares" step="any" class="form-control" value="{{ $investment->number_of_shares }}" required></div>
                    <div class="col-md-4 mb-3"><label>Purchase Price/Share</label><input type="number" name="purchase_price_per_share" step="0.01" class="form-control" value="{{ $investment->purchase_price_per_share }}" required></div>
                </div>
            @elseif($investment->type == 'fixedDeposit')
                 <h5>Fixed Deposit Details</h5>
                 <div class="row">
                     <div class="col-md-6 mb-3"><label>Bank Name</label><input type="text" name="bank_name" class="form-control" value="{{ $investment->bank_name }}" required></div>
                     <div class="col-md-6 mb-3"><label>Principal Amount</label><input type="number" name="principal_amount" step="0.01" class="form-control" value="{{ $investment->principal_amount }}" required></div>
                 </div>
            @endif
            {{-- Yahan baaki types ke liye @elseif blocks add karein --}}
            
            <button type="submit" class="btn btn-primary mt-3">Update Investment</button>
            <a href="{{ route('admin.investments.index') }}" class="btn btn-secondary mt-3">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>