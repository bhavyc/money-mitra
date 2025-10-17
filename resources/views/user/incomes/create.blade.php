<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Income</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">Add New Income</h1>

 

    <form action="{{ route('incomes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="source" class="form-label">Income Source</label>
            <input type="text" name="source" id="source" class="form-control" value="{{ old('source') }}" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount (₹)</label>
            <input type="number" name="amount" id="amount" class="form-control" step="0.01" value="{{ old('amount') }}" required>
        </div>

        <div class="mb-3">
            <label for="income_date" class="form-label">Income Date</label>
            <input type="date" name="income_date" id="income_date" class="form-control" value="{{ old('income_date') ?? date('Y-m-d') }}" required>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" id="notes" class="form-control">{{ old('notes') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="contribution_percentage" class="form-label">Contribution to Savings (%)</label>
            <input type="number" name="contribution_percentage" id="contribution_percentage" class="form-control" min="0" max="100" value="{{ old('contribution_percentage',10) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Add Income</button>
        <a href="{{ route('incomes.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
