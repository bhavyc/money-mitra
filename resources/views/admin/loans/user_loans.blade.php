<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Loans | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <a href="{{ url('admin/loans') }}" class="btn btn-secondary mb-3">&larr; Back</a>
    <h3 class="text-success mb-3">Loans for {{ $user->name }}</h3>

    <h5>Borrowed Loans</h5>
    <table class="table table-bordered mb-5">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Party</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Loan Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($borrowed as $loan)
            <tr>
                <td>{{ $loan->id }}</td>
                <td>{{ $loan->party_name }}</td>
                <td>₹{{ number_format($loan->principal_amount, 2) }}</td>
                <td>{{ ucfirst($loan->status) }}</td>
                <td>{{ $loan->loan_date }}</td>
                <td><a href="{{ url('admin/loans/'.$loan->id) }}" class="btn btn-sm btn-primary">View</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No borrowed loans</td></tr>
        @endforelse
        </tbody>
    </table>

    <h5>Lent Loans</h5>
    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Party</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Loan Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($lent as $loan)
            <tr>
                <td>{{ $loan->id }}</td>
                <td>{{ $loan->party_name }}</td>
                <td>₹{{ number_format($loan->principal_amount, 2) }}</td>
                <td>{{ ucfirst($loan->status) }}</td>
                <td>{{ $loan->loan_date }}</td>
                <td><a href="{{ url('admin/loans/'.$loan->id) }}" class="btn btn-sm btn-primary">View</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No lent loans</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
