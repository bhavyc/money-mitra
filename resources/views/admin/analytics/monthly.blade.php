<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monthly Expenses Analytics | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: linear-gradient(to right, #e0f7fa, #f0f4f8); font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 20px; box-shadow: 0 12px 24px rgba(0,0,0,0.08); margin-bottom: 2rem; }
    </style>
</head>
<body>
<div class="container my-5">
    <h2 class="mb-4 text-center">📊 Monthly Expenses Analytics (All Users)</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="card p-4">
                <h5>Expenses by Category</h5>
                <canvas id="monthlyPieChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4">
                <h5>Expenses Over Time</h5>
                <canvas id="monthlyLineChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const monthlyCategories = {!! json_encode($users->flatMap(fn($u) => $u->expenses->where('expense_date', '>=', \Carbon\Carbon::now()->startOfMonth())->groupBy('category')->map(fn($e) => $e->sum('amount'))) !!};
    const pieData = { labels:Object.keys(monthlyCategories), datasets:[{data:Object.values(monthlyCategories), backgroundColor:['#0d6efd','#198754','#ffc107','#dc3545','#6c757d','#6610f2']}]};
    new Chart(document.getElementById('monthlyPieChart'), { type:'pie', data:pieData });

    const monthlyDates = {!! json_encode($users->flatMap(fn($u) => $u->expenses->where('expense_date', '>=', \Carbon\Carbon::now()->startOfMonth())->groupBy(fn($e)=>$e->expense_date->format('Y-m-d'))->map(fn($e)=>$e->sum('amount')))) !!};
    const lineData = { labels:Object.keys(monthlyDates), datasets:[{label:'Expense Amount (₹)', data:Object.values(monthlyDates), borderColor:'#0d6efd', backgroundColor:'rgba(13,110,253,0.2)', fill:true, tension:0.3}]};
    new Chart(document.getElementById('monthlyLineChart'), { type:'line', data:lineData });
</script>
</body>
</html>
