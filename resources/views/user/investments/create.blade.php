<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Investment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">Add New Investment</h1>

    

    <form action="{{ route('investments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="investment_name" class="form-label">Investment Name</label>
            <input type="text" name="investment_name" id="investment_name" class="form-control" value="{{ old('investment_name') }}" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount (₹)</label>
            <input type="number" name="amount" id="amount" class="form-control" step="0.01" value="{{ old('amount') }}" required>
        </div>

        <div class="mb-3">
            <label for="current_value" class="form-label">Current Value (₹)</label>
            <input type="number" name="current_value" id="current_value" class="form-control" step="0.01" value="{{ old('current_value') }}">
        </div>

        <div class="mb-3">
            <label for="investment_date" class="form-label">Investment Date</label>
            <input type="date" name="investment_date" id="investment_date" class="form-control" value="{{ old('investment_date') }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" id="type" class="form-control" required>
                <option value="stocks" {{ old('type')=='stocks'?'selected':'' }}>Stocks</option>
                <option value="mutual fund" {{ old('type')=='mutual fund'?'selected':'' }}>Mutual Fund</option>
                <option value="fixed deposit" {{ old('type')=='fixed deposit'?'selected':'' }}>Fixed Deposit</option>
                <option value="others" {{ old('type')=='others'?'selected':'' }}>Others</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" id="notes" class="form-control">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Add Investment</button>
        <a href="{{ route('investments.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
