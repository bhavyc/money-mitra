<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Incomes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">My Incomes</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('incomes.create') }}" class="btn btn-primary mb-3">Add New Income</a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Source</th>
                <th>Amount (₹)</th>
                <th>Date</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incomes as $income)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $income->source }}</td>
                <td>{{ number_format($income->amount,2) }}</td>
                <td>{{ $income->income_date }}</td>
                <td>{{ $income->notes }}</td>
                <td>
                    <a href="{{ route('incomes.edit',$income->id) }}" class="btn btn-sm btn-warning">Edit</a>
                   <form action="{{ route('incomes.destroy', $income->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this income?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
</form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>
