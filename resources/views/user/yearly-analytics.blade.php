<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Yearly Expenses Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: linear-gradient(to right, #e0f7fa, #f0f4f8); font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .card { border-radius: 20px; box-shadow: 0 12px 24px rgba(0,0,0,0.08); margin-bottom: 2rem; }
        h2 { text-align: center; margin-bottom: 2rem; }
        h5 { margin-bottom: 1rem; color: #11998e; }
        canvas { background-color: #fff; border-radius: 12px; padding: 10px; }
    </style>
</head>
<body>
<div class="container my-5">
    <h2>📊 Yearly Expenses Analytics (You)</h2>

    <div class="row">
        <!-- Category Pie Chart -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5>Expenses by Category</h5>
                <canvas id="pieChart"></canvas>
            </div>
        </div>

        <!-- Monthly Line Chart -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5>Expenses Over Months</h5>
                <canvas id="lineChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const labels = {!! json_encode($labels) !!};
    const data = {!! json_encode($data) !!};
    const categoryLabels = {!! json_encode($categoryLabels) !!};
    const categoryData = {!! json_encode($categoryData) !!};

    // Line chart: Monthly expenses
    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Expense Amount (₹)',
                data: data,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true,
                tension: 0.3
            }]
        }
    });

    // Pie chart: Category breakdown
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryData,
                backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6c757d','#6610f2']
            }]
        }
    });
</script>
</body>
</html>
