<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Savings Goals - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4"> All Savings Goals</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Goal Name</th>
                <th>Target Amount</th>
                <th>Target Month</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($savings as $saving)
                <tr>
                    <td>{{ $saving->id }}</td>
                    <td>{{ $saving->user->name ?? 'Unknown' }}</td>
                    <td>{{ $saving->goal_name }}</td>
                    <td>₹{{ number_format($saving->target_amount, 2) }}</td>
                    <td>{{ $saving->target_month }}</td>
                    <td>
                        <a href="{{ route('admin.savings.show', $saving->id) }}" class="btn btn-sm btn-primary">View</a>
                        <form action="{{ route('admin.savings.destroy', $saving->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this goal?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No savings goals found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
