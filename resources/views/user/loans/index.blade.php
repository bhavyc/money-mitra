<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Loans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h1 class="mb-4">My Loans</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('loans.create') }}" class="btn btn-primary mb-3">Add New Loan</a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Lender</th>
                <th>Amount (₹)</th>
                <th>Interest (%)</th>
                <th>Start Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $loan->lender_name }}</td>
                <td>{{ number_format($loan->amount,2) }}</td>
                <td>{{ $loan->interest_rate }}</td>
                <td>{{ $loan->start_date }}</td>
                <td>{{ $loan->due_date ?? '-' }}</td>
                <td>{{ ucfirst($loan->status) }}</td>
                <td>{{ $loan->notes }}</td>
                <td>
                    <a href="{{ route('loans.edit',$loan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('loans.destroy',$loan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
</body>
</html>
