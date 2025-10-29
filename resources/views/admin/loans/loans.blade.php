<!DOCTYPE html>
<html>
<head>
    <title>All Loans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-danger">All Loans</h2>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
            <!-- <a href="{{ route('admin.loans.create') }}" class="btn btn-danger">Add New Loan</a> -->
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    
    <div class="card p-3 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>User</th>
                        <th>Type</th>
                        <th>Party</th>
                        <th>Principal (₹)</th>
                        <th>Remaining (₹)</th>
                        <th>Interest Rate</th>
                        <th>Installments</th>
                        <th>Status</th>
                        <!-- <th>Actions</th> -->
                    </tr>
                </thead>
                <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>{{ $loan->user->name ?? 'N/A' }}</td>
                        <td><span class="badge bg-{{ $loan->loan_type === 'lent' ? 'success' : 'warning text-dark' }}">{{ ucfirst($loan->loan_type) }}</span></td>
                        <td>{{ $loan->party_name }}</td>
                        <td>{{ number_format($loan->principal_amount, 2) }}</td>
                        <td>{{ number_format($loan->remaining_balance, 2) }}</td>
                        <td>{{ $loan->interest_rate ?? 0 }}%</td>
                        <td>
                            @if($loan->has_installments)
                                <span class="badge bg-primary">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td><span class="badge bg-{{ $loan->status === 'completed' ? 'success' : 'secondary' }}">{{ ucfirst($loan->status) }}</span></td>
                        <!-- <td>
                             <a href="{{ route('admin.loans.show', $loan->id) }}" class="btn btn-sm btn-info">View Details</a>
                            <a href="{{ route('admin.loans.edit', $loan->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        </td> -->
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center">No loans found.</td></tr>
                @endforelse
                </tbody>
            </table>
            
             <div class="d-flex justify-content-center mt-3">
  {{ $loans->links('pagination::bootstrap-5') }}
</div>
        </div>
    </div>
</div>
</body>
</html>