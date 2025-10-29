<!DOCTYPE html>
<html>
<head>
    <title>Edit Loan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 800px;">
        <h2 class="mb-4">Edit Loan #{{ $loan->id }}</h2>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.loans.update', $loan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-select" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $loan->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Loan Type</label>
                    <select name="loan_type" class="form-select" required>
                        <option value="borrowed" {{ old('loan_type', $loan->loan_type) == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                        <option value="lent" {{ old('loan_type', $loan->loan_type) == 'lent' ? 'selected' : '' }}>Lent</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Party Name</label>
                <input type="text" name="party_name" class="form-control" value="{{ old('party_name', $loan->party_name) }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Principal Amount (₹)</label>
                    <input type="number" step="0.01" name="principal_amount" class="form-control" value="{{ old('principal_amount', $loan->principal_amount) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Interest Rate (%)</label>
                    <input type="number" step="0.01" name="interest_rate" class="form-control" value="{{ old('interest_rate', $loan->interest_rate) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Loan Date</label>
                    <input type="date" name="loan_date" class="form-control" value="{{ old('loan_date', $loan->loan_date->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Due Date (Optional)</label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $loan->due_date ? $loan->due_date->format('Y-m-d') : '') }}">
                </div>
            </div>
            <hr>
            <h6>Advanced Options</h6>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Interest Type</label>
                    <select name="interest_type" class="form-select">
                        <option value="simple" {{ old('interest_type', $loan->interest_type) == 'simple' ? 'selected' : '' }}>Simple</option>
                        <option value="compound" {{ old('interest_type', $loan->interest_type) == 'compound' ? 'selected' : '' }}>Compound</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Compound Frequency</label>
                    <select name="compound_frequency" class="form-select">
                        <option value="" {{ old('compound_frequency', $loan->compound_frequency) == '' ? 'selected' : '' }}>N/A</option>
                        <option value="monthly" {{ old('compound_frequency', $loan->compound_frequency) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="quarterly" {{ old('compound_frequency', $loan->compound_frequency) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                        <option value="yearly" {{ old('compound_frequency', $loan->compound_frequency) == 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Late Fee Type</label>
                    <select name="late_fee_type" class="form-select">
                        <option value="fixed" {{ old('late_fee_type', $loan->late_fee_type) == 'fixed' ? 'selected' : '' }}>Fixed</option>
                        <option value="percentage" {{ old('late_fee_type', $loan->late_fee_type) == 'percentage' ? 'selected' : '' }}>Percentage</option>
                        <option value="daily" {{ old('late_fee_type', $loan->late_fee_type) == 'daily' ? 'selected' : '' }}>Daily</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Late Fee Amount</label>
                    <input type="number" step="0.01" name="late_fee_amount" class="form-control" value="{{ old('late_fee_amount', $loan->late_fee_amount) }}">
                </div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="has_installments" value="1" id="has_installments" {{ old('has_installments', $loan->has_installments) ? 'checked' : '' }}>
                <label class="form-check-label" for="has_installments">This loan has installments</label>
            </div>
            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $loan->notes) }}</textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Loan</button>
            <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>