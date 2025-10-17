<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Weekly Expenses Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #f0f4f8);
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 12px 24px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        h2 { text-align: center; margin-bottom: 2rem; }
        h5 { margin-bottom: 1rem; color: #11998e; }
        canvas { background-color: #fff; border-radius: 12px; padding: 10px; }
    </style>
</head>
<body>
<div class="container my-5">
    <h2>📊 Weekly Expenses Analytics (You)</h2>

    <div class="row">
        <!-- Category Pie Chart -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5>Expenses by Category</h5>
                <canvas id="weeklyPieChart"></canvas>
            </div>
        </div>

        <!-- Daily Line Chart -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5>Expenses Over Days</h5>
                <canvas id="weeklyLineChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const weeklyLabels = {!! json_encode($weeklyLabels) !!};
    const weeklyData = {!! json_encode($weeklyData) !!};
    const categoryLabels = {!! json_encode($categoryLabels) !!};
    const categoryTotals = {!! json_encode($categoryTotals) !!};

    // Line chart: Daily expenses
    new Chart(document.getElementById('weeklyLineChart'), {
        type: 'line',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Expense Amount (₹)',
                data: weeklyData,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true,
                tension: 0.3
            }]
        }
    });

    // Pie chart: Category breakdown
    new Chart(document.getElementById('weeklyPieChart'), {
        type: 'pie',
        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryTotals,
                backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6c757d','#6610f2']
            }]
        }
    });
</script>

</body>
</html>
