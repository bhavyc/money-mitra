<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Incomes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <h1 class="mb-4">All Incomes</h1>
    <a href="{{ route('admin.incomes.create') }}" class="btn btn-success mb-3">Add Income</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>User</th>
                <th>Source</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incomes as $income)
            <tr>
                <td>{{ $income->user->name }} ({{ $income->user->email }})</td>
                <td>{{ $income->source }}</td>
                <td>{{ $income->amount }}</td>
                <td>{{ $income->income_date }}</td>
                <td>{{ $income->notes }}</td>
                <td>
                    <a href="{{ route('admin.incomes.edit', $income->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('admin.incomes.destroy', $income->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this income?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
