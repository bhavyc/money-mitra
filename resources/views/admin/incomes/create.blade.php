<!DOCTYPE html>
<html>
<head>
    <title>Add Income</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 600px;">
        <h2 class="mb-4">Add New Income</h2>
        <form action="{{ route('admin.incomes.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">User</label>
                <select name="user_id" class="form-select" required>
                    <option value="">Select User</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Source</label>
                <input type="text" name="source" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" name="amount" class="form-control" step="0.01" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Income Date</label>
                <input type="date" name="income_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contribution % to Savings (Optional)</label>
                <input type="number" name="contribution_percentage" class="form-control" min="0" max="100">
            </div>
            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Add Income</button>
            <a href="{{ route('admin.incomes.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>