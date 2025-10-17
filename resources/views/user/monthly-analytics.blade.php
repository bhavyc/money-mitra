<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>Monthly Expenses Analytics | Personal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { 
            background: linear-gradient(to right, #e0f7fa, #f0f4f8); 
            font-family: 'Segoe UI', sans-serif; 
            padding-top: 30px;
        }
        .card { 
            border-radius: 20px; 
            box-shadow: 0 12px 24px rgba(0,0,0,0.08); 
            margin-bottom: 2rem; 
        }
        h2 {
            color: #11998e;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4 text-center">📊 My Monthly Expenses Analytics</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="card p-4">
                <h5>Expenses by Category</h5>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4">
                <h5>Expenses Over Time</h5>
                <canvas id="lineChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // Pie chart: Category breakdown
    const categoryLabels = {!! json_encode($categoryLabels) !!};
    const categoryTotals = {!! json_encode($categoryTotals) !!};
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryTotals,
                backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6c757d','#6610f2']
            }]
        },
        options: { responsive: true }
    });

    // Line chart: Expense trend over the month
    const expenseTrendLabels = {!! json_encode($expenseTrendLabels) !!};
    const expenseTrendData = {!! json_encode($expenseTrendData) !!};
    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: {
            labels: expenseTrendLabels,
            datasets: [{
                label: 'Expense Amount (₹)',
                data: expenseTrendData,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true }
    });
</script>
</body>
</html>
