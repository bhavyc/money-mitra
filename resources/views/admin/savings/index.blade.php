<!DOCTYPE html>
<html>
<head>
    <title>All Savings Goals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">All Savings Goals</h2>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
            <!-- <a href="{{ route('admin.savings.create') }}" class="btn btn-primary">Create New Goal</a> -->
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
                        <th>Goal Name</th>
                        <th>Target (₹)</th>
                        <th>Progress</th>
                        <th>Contributions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($savings as $saving)
                        @php
                            $progress = $saving->target_amount > 0 ? ($saving->current_amount / $saving->target_amount) * 100 : 0;
                        @endphp
                        <tr>
                            <td>{{ $saving->user->name ?? 'N/A' }}</td>
                            <td>{{ $saving->goal_name }}</td>
                            <td>{{ number_format($saving->target_amount, 2) }}</td>
                            <td>
                                <div class="progress" title="Saved: ₹{{ number_format($saving->current_amount, 2) }}">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%;">{{ number_format($progress, 1) }}%</div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $saving->contributions_count }}</span>
                            </td>
                            <td><span class="badge bg-{{ $saving->status == 'completed' ? 'success' : 'warning text-dark' }}">{{ ucfirst($saving->status) }}</span></td>
                            <td>
                                <a href="{{ route('admin.savings.show', $saving->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('admin.savings.edit', $saving->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No savings goals found.</td></tr>
                    @endforelse
                </tbody>
            </table>
             
             <div class="d-flex justify-content-center mt-3">
  {{ $savings->links('pagination::bootstrap-5') }}
</div>
        </div>
    </div>
</div>
</body>
</html> 