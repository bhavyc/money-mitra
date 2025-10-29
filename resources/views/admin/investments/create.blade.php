<!DOCTYPE html>
<html>
<head>
    <title>Add Investment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 800px;">
        <h2 class="mb-4">Add New Investment</h2>
        <form action="{{ route('admin.investments.store') }}" method="POST">
            @csrf
            {{-- Common Fields --}}
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">User</label><select name="user_id" class="form-select" required><option value="">Select User</option>@foreach($users as $user)<option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach</select></div>
                <div class="col-md-6 mb-3"><label class="form-label">Investment Type</label><select name="type" id="investmentType" class="form-select" required><option value="">Select Type</option><option value="stocks">Stocks</option><option value="mutualFund">Mutual Fund</option><option value="fixedDeposit">Fixed Deposit</option><option value="gold">Gold</option><option value="realEstate">Real Estate</option><option value="recurringDeposit">Recurring Deposit</option><option value="others">Others</option></select></div>
            </div>
            <div class="mb-3"><label class="form-label">Investment Name (e.g., "My Stocks Portfolio", "HDFC FD")</label><input type="text" name="investment_name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Investment Date</label><input type="date" name="investment_date" class="form-control" required></div>
            <hr>
            {{-- Type-Specific Fields --}}
            <div id="specific-fields-container"></div>
            
            <button type="submit" class="btn btn-primary mt-3">Save Investment</button>
            <a href="{{ route('admin.investments.index') }}" class="btn btn-secondary mt-3">Cancel</a>
        </form>
    </div>
</div>

<script>
    const fieldsHtml = {
        stocks: `<h5>Stock Details</h5><div class="row"><div class="col-md-4 mb-3"><label>Stock Symbol</label><input type="text" name="stock_symbol" class="form-control" required></div><div class="col-md-4 mb-3"><label>Number of Shares</label><input type="number" name="number_of_shares" step="any" class="form-control" required></div><div class="col-md-4 mb-3"><label>Purchase Price/Share</label><input type="number" name="purchase_price_per_share" step="0.01" class="form-control" required></div></div>`,
        mutualFund: `<h5>Mutual Fund Details</h5><div class="mb-3"><label>Fund Name</label><input type="text" name="fund_name" class="form-control" required></div><div class="form-check mb-3"><input type="checkbox" name="is_sip" value="1" class="form-check-input"><label class="form-check-label">Is this a SIP?</label></div>`,
        fixedDeposit: `<h5>Fixed Deposit Details</h5><div class="row"><div class="col-md-6 mb-3"><label>Bank Name</label><input type="text" name="bank_name" class="form-control" required></div><div class="col-md-6 mb-3"><label>Principal Amount</label><input type="number" name="principal_amount" step="0.01" class="form-control" required></div></div><div class="row"><div class="col-md-6 mb-3"><label>Interest Rate (%)</label><input type="number" name="interest_rate" step="0.01" class="form-control" required></div><div class="col-md-6 mb-3"><label>Tenure (Months)</label><input type="number" name="tenure_months" class="form-control" required></div></div>`,
        gold: `<h5>Gold Details</h5><div class="row"><div class="col-md-6 mb-3"><label>Weight (grams)</label><input type="number" name="weight_in_grams" step="0.001" class="form-control" required></div><div class="col-md-6 mb-3"><label>Purchase Rate/Gram</label><input type="number" name="purchase_rate_per_gram" step="0.01" class="form-control" required></div></div>`,
        realEstate: `<h5>Real Estate Details</h5><div class="mb-3"><label>Property Type</label><input type="text" name="property_type" class="form-control" required></div><div class="mb-3"><label>Purchase Price</label><input type="number" name="purchase_price" step="0.01" class="form-control"></div>`,
        recurringDeposit: `<h5>Recurring Deposit Details</h5><div class="row"><div class="col-md-6 mb-3"><label>Bank Name</label><input type="text" name="rd_bank_name" class="form-control" required></div><div class="col-md-6 mb-3"><label>Monthly Installment</label><input type="number" name="monthly_installment" step="0.01" class="form-control" required></div></div>`,
        others: `<h5>Other Investment Details</h5><div class="mb-3"><label>Amount Invested</label><input type="number" name="amount" step="0.01" class="form-control" required></div>`
    };

    document.getElementById('investmentType').addEventListener('change', function() {
        document.getElementById('specific-fields-container').innerHTML = fieldsHtml[this.value] || '';
    });
</script>
</body>
</html>