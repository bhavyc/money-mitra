<!DOCTYPE html>
<html>
<head>
    <title>All Incomes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success">All Incomes</h2>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
            <!-- <a href="{{ route('admin.incomes.create') }}" class="btn btn-success">Add New Income</a> -->
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-3 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>User</th>
                        <th>Source</th>
                        <th>Amount (₹)</th>
                        <th>Date</th>
                        <th>Related Active Savings Goals</th>
                        <!-- <th>Actions</th> -->
                    </tr>
                </thead>
                <tbody>
                    @forelse($incomes as $income)
                    <tr>
                        <td>{{ $income->user->name ?? 'N/A' }}</td>
                        <td>{{ $income->source }}</td>
                        <td>{{ number_format($income->amount, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($income->income_date)->format('d M Y') }}</td>
                        <td>
                            @if($income->user && $income->user->savings->isNotEmpty())
                                @foreach($income->user->savings->where('status', 'active') as $saving)
                                    <a href="{{ route('admin.savings.show', $saving->id) }}" class="badge bg-info text-dark text-decoration-none m-1">
                                        {{ $saving->goal_name }}
                                    </a>
                                @endforeach
                            @else
                                <span class="text-muted">No Active Goals</span>
                            @endif
                        </td>
                        <!-- <td>
                              
                            <a href="{{ route('admin.incomes.edit', $income->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.incomes.destroy', $income->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td> -->
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No incomes found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
           <div class="d-flex justify-content-center mt-3">
  {{ $incomes->links('pagination::bootstrap-5') }}
</div>
        </div>
    </div>
</div>
</body>
</html>