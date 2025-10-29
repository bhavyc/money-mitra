<!DOCTYPE html>
<html>
<head>
    <title>Loan Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-danger">Loan Details: {{ $loan->party_name }}</h2>
        <div>
            <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-secondary">Back to All Loans</a>
           <a href="{{ route('admin.loans.edit', $loan->id) }}" class="btn btn-primary">Edit Loan</a>
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <!-- Main Loan Details -->
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5>Primary Information</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between"><strong>User:</strong> <span>{{ $loan->user->name ?? 'N/A' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Party Name:</strong> <span>{{ $loan->party_name }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Loan Type:</strong> <span><span class="badge bg-{{ $loan->loan_type === 'lent' ? 'success' : 'warning text-dark' }}">{{ ucfirst($loan->loan_type) }}</span></span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Status:</strong> <span><span class="badge bg-{{ $loan->status === 'completed' ? 'success' : ($loan->isOverdue() ? 'danger' : 'secondary') }}">{{ ucfirst($loan->status) }}</span></span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Loan Date:</strong> <span>{{ $loan->loan_date->format('d M, Y') }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Due Date:</strong> <span>{{ $loan->due_date ? $loan->due_date->format('d M, Y') : 'N/A' }}</span></li>
                        <li class="list-group-item"><strong>Notes:</strong> <p class="mt-1 text-muted">{{ $loan->notes ?? 'No notes provided.' }}</p></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5>Financial Details</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between"><strong>Principal Amount:</strong> <span class="fw-bold">₹{{ number_format($loan->principal_amount, 2) }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Remaining Balance:</strong> <span class="fw-bold text-danger">₹{{ number_format($loan->remaining_balance, 2) }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Interest Rate:</strong> <span>{{ $loan->interest_rate ?? 0 }}%</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Interest Type:</strong> <span>{{ ucfirst($loan->interest_type) ?? 'N/A' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Compound Frequency:</strong> <span>{{ ucfirst($loan->compound_frequency) ?? 'N/A' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Late Fee Type:</strong> <span>{{ ucfirst($loan->late_fee_type) ?? 'N/A' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Late Fee Amount:</strong> <span>{{ $loan->late_fee_amount ?? 'N/A' }}</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments and Installments -->
    <div class="row">
        <!-- Payments Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                     <h5>Payment History</h5>
                </div>
                <div class="card-body">
                    @if($loan->payments->count() > 0)
                    <table class="table table-sm table-striped">
                        <thead><tr><th>Date</th><th>Amount (₹)</th><th>Notes</th></tr></thead>
                        <tbody>
                        @foreach($loan->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date->format('d M, Y') }}</td>
                                <td>{{ number_format($payment->amount, 2) }}</td>
                                <td>{{ $payment->notes }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    @else
                    <p class="text-center text-muted">No payments have been recorded yet.</p>
                    @endif
                </div>
            </div>

             <!-- Add Payment Form -->
            <div class="card shadow-sm">
                 <div class="card-header bg-dark text-white"><h5>Add New Payment</h5></div>
                 <div class="card-body">
                     <form action="{{ route('admin.loans.payments.store', $loan->id) }}" method="POST">
                         @csrf
                         <div class="mb-3"><label for="amount" class="form-label">Amount</label><input type="number" step="0.01" class="form-control" id="amount" name="amount" required></div>
                         <div class="mb-3"><label for="payment_date" class="form-label">Payment Date</label><input type="date" class="form-control" id="payment_date" name="payment_date" value="{{ date('Y-m-d') }}" required></div>
                         <div class="mb-3"><label for="notes" class="form-label">Notes</label><textarea class="form-control" id="notes" name="notes" rows="2"></textarea></div>
                         <button type="submit" class="btn btn-success">Record Payment</button>
                     </form>
                 </div>
            </div>
        </div>

        <!-- Installments Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white"><h5>Installment Plan</h5></div>
                <div class="card-body">
                    @if($loan->has_installments && $loan->installments->count() > 0)
                        <table class="table table-sm table-striped">
                            <thead><tr><th>#</th><th>Due Date</th><th>Amount (₹)</th><th>Status</th></tr></thead>
                            <tbody>
                            @foreach($loan->installments as $installment)
                                <tr>
                                    <td>{{ $installment->installment_number }}</td>
                                    <td>{{ $installment->due_date->format('d M, Y') }}</td>
                                    <td>{{ number_format($installment->amount, 2) }}</td>
                                    <td><span class="badge bg-{{ $installment->status === 'paid' ? 'success' : 'warning text-dark' }}">{{ ucfirst($installment->status) }}</span></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-center text-muted">This is a single-payment loan. No installments are scheduled.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>