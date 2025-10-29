<!DOCTYPE html>
<html>
<head>
    <title>All Investments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-info">All Investments</h2>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
            <!-- <a href="{{ route('admin.investments.create') }}" class="btn btn-info">Add New Investment</a> -->
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card p-3 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>User</th>
                        <th>Investment Name</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Invested Value (₹)</th>
                        <!-- <th>Actions</th> -->
                    </tr>
                </thead>
                <tbody>
                    @forelse($investments as $investment)
                    <tr>
                        <td>{{ $investment->user->name ?? 'N/A' }}</td>
                        <td>{{ $investment->investment_name }}</td>
                        <td><span class="badge bg-info">{{ $investment->type }}</span></td>
                        <td>{{ $investment->investment_date->format('d M Y') }}</td>
                        <td>
                            @php
                                $investedValue = 
                                    $investment->principal_amount ?? 
                                    $investment->purchase_price ?? 
                                    $investment->amount ?? 
                                    ($investment->purchase_price_per_share * $investment->number_of_shares) ?? 
                                    ($investment->purchase_price_per_coin * $investment->number_of_coins) ??
                                    0;
                            @endphp
                            {{ number_format($investedValue, 2) }}
                        </td>
                         <!-- <td>
                             <a href="{{ route('admin.investments.show', $investment->id) }}" class="btn btn-sm btn-secondary">View</a>  
                             <a href="{{ route('admin.investments.edit', $investment->id) }}" class="btn btn-sm btn-primary">Edit</a>  
                         </td>   -->
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">No investments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
           <div class="d-flex justify-content-center mt-3">
  {{ $investments->links('pagination::bootstrap-5') }}
</div>
        </div>
    </div>
</div>
</body>
</html>