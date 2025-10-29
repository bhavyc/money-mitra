<!DOCTYPE html>
<html>
<head>
    <title>Create Loan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 800px;">
        <h2 class="mb-4">Add New Loan</h2>
        <form action="{{ route('admin.loans.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">User</label><select name="user_id" class="form-select" required><option value="">Select User</option>@foreach($users as $user)<option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach</select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Loan Type</label><select name="loan_type" class="form-select" required><option value="borrowed">Borrowed</option><option value="lent">Lent</option></select></div>
            </div>
            <div class="mb-3"><label class="form-label">Party Name</label><input type="text" name="party_name" class="form-control" required></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Principal Amount (₹)</label><input type="number" step="0.01" name="principal_amount" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Interest Rate (%)</label><input type="number" step="0.01" name="interest_rate" class="form-control"></div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Loan Date</label><input type="date" name="loan_date" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Due Date (Optional)</label><input type="date" name="due_date" class="form-control"></div>
            </div>
            <hr>
            <h6>Advanced Options</h6>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Interest Type</label><select name="interest_type" class="form-select"><option value="simple">Simple</option><option value="compound">Compound</option></select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Compound Frequency</label><select name="compound_frequency" class="form-select"><option value="">N/A</option><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="yearly">Yearly</option></select></div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Late Fee Type</label><select name="late_fee_type" class="form-select"><option value="fixed">Fixed</option><option value="percentage">Percentage</option><option value="daily">Daily</option></select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Late Fee Amount</label><input type="number" step="0.01" name="late_fee_amount" class="form-control"></div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="has_installments" value="1" id="has_installments">
                <label class="form-check-label" for="has_installments">This loan has installments</label>
            </div>
            <div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
            
            <button type="submit" class="btn btn-danger">Save Loan</button>
            <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>