<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yearly Expenses Analytics - {{ $group->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

    <div class="container">
        <h1 class="mb-4">Yearly Expenses Analytics - {{ $group->name }}</h1>

        <!-- Table -->
        <table class="table table-bordered mb-5">
            <thead class="table-dark">
                <tr>
                    <th>Year</th>
                    <th>Total Expense</th>
                </tr>
            </thead>
            <tbody>
                @foreach($yearlyExpenses as $expense)
                <tr>
                    <td>{{ $expense->year }}</td>
                    <td>{{ $expense->total_yearly_expense ?? 0 }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row">
            <!-- Line Chart -->
            <div class="col-md-6">
                <h3 class="mb-3">Yearly Expense Trend</h3>
                <canvas id="lineChart"></canvas>
            </div>

            <!-- Pie Chart -->
            <div class="col-md-6">
                <h3 class="mb-3">Category-wise Distribution</h3>
                <canvas id="pieChart" height="250"></canvas> <!-- smaller size -->
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Line Chart Data
        const lineLabels = @json($yearlyExpenses->pluck('year'));
        const lineData = @json($yearlyExpenses->pluck('total_yearly_expense'));

        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: lineLabels,
                datasets: [{
                    label: 'Yearly Expenses',
                    data: lineData,
                    fill: false,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.4)',
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Pie Chart Data
        const pieLabels = @json($categoryExpenses->keys()); // category names
        const pieData = @json($categoryExpenses->values()); // category totals

        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: pieLabels,
                datasets: [{
                    data: pieData,
                    backgroundColor: [
                        'rgba(0, 128, 0, 0.6)',
                        'rgba(34, 139, 34, 0.6)',
                        'rgba(50, 205, 50, 0.6)',
                        'rgba(144, 238, 144, 0.6)',
                        'rgba(0, 100, 0, 0.6)',
                        'rgba(107, 142, 35, 0.6)'
                    ]
                }]
            },
            options: { responsive: true }
        });
    </script>
</body>
</html>
