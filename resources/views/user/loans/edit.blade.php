<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Loan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h1 class="mb-4">Edit Loan</h1>

  

    <form action="{{ route('loans.update',$loan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="lender_name" class="form-label">Lender Name</label>
            <input type="text" name="lender_name" id="lender_name" class="form-control" value="{{ old('lender_name',$loan->lender_name) }}" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount (₹)</label>
            <input type="number" name="amount" id="amount" class="form-control" step="0.01" value="{{ old('amount',$loan->amount) }}" required>
        </div>

        <div class="mb-3">
            <label for="interest_rate" class="form-label">Interest Rate (%)</label>
            <input type="number" name="interest_rate" id="interest_rate" class="form-control" step="0.01" value="{{ old('interest_rate',$loan->interest_rate) }}">
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date',$loan->start_date) }}" required>
        </div>

        <div class="mb-3">
            <label for="due_date" class="form-label">Due Date</label>
            <input type="date" name="due_date" id="due_date" class="form-control" value="{{ old('due_date',$loan->due_date) }}">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="active" {{ old('status',$loan->status)=='active'?'selected':'' }}>Active</option>
                <option value="closed" {{ old('status',$loan->status)=='closed'?'selected':'' }}>Closed</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" id="notes" class="form-control">{{ old('notes',$loan->notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update Loan</button>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
