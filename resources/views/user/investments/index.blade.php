<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Investments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">My Investments</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('investments.create') }}" class="btn btn-primary mb-3">Add New Investment</a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Type</th>
                <th>Invested Amount (₹)</th>
                <th>Current Value (₹)</th>
                <th>Investment Date</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($investments as $inv)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $inv->investment_name }}</td>
                <td>{{ ucfirst($inv->type) }}</td>
                <td>{{ number_format($inv->amount,2) }}</td>
                <td>{{ number_format($inv->current_value,2) }}</td>
                <td>{{ $inv->investment_date }}</td>
                <td>{{ $inv->notes }}</td>
                <td>
                    <a href="{{ route('investments.edit',$inv->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('investments.destroy',$inv->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
