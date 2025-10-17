<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $user->name }} | Yearly Personal Expense Analytics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8fbff, #eef2f7);
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        h2 {
            font-weight: 600;
            color: #0d6efd;
        }
        h5 {
            font-weight: 500;
            color: #333;
        }
        .btn-outline-primary {
            border-radius: 50px;
        }
        .chart-container {
            position: relative;
            height: 400px;
        }
    </style>
</head>
<body class="p-5">
<div class="container">
    <!-- Back Button -->
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary mb-4 px-4">
        ⬅ Back
    </a>

    <!-- Title -->
    <h2 class="mb-5 text-center">
        📊 Yearly Personal Expense Analytics <br>
        <small class="text-muted">for {{ $user->name }}</small>
    </h2>

    <div class="row g-4">
        <!-- Line Chart -->
        <div class="col-lg-8">
            <div class="card p-4">
                <h5 class="mb-3">Yearly Personal Expenses</h5>
                <div class="chart-container">
                    <canvas id="yearlyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-lg-4">
            <div class="card p-4">
                <h5 class="mb-3">Category Breakdown (All Years)</h5>
                @if(!empty($categoryValues))
                    <div class="chart-container" style="height: 350px;">
                        <canvas id="pieChart"></canvas>
                    </div>
                @else
                    <p class="text-muted text-center my-5">No data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Line Chart (Yearly)
    const yearlyCtx = document.getElementById('yearlyChart').getContext('2d');
    new Chart(yearlyCtx, {
        type: 'line',
        data: {
            labels: @json($years),
            datasets: [{
                label: 'Total Personal Expenses (₹)',
                data: @json($totals),
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.2)',
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointBackgroundColor: '#0d6efd',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true, position: 'top' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '₹' + context.raw.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value;
                        }
                    }
                }
            }
        }
    });

    // Pie Chart (Category breakdown)
    @if(!empty($categoryValues))
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: @json($categories ?? []),
            datasets: [{
                data: @json($categoryValues ?? []),
                backgroundColor: [
                    '#0d6efd',
                    '#198754',
                    '#dc3545',
                    '#ffc107',
                    '#20c997',
                    '#6f42c1',
                    '#fd7e14',
                    '#0dcaf0',
                    '#adb5bd'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ₹' + context.raw.toLocaleString();
                        }
                    }
                }
            }
        }
    });
    @endif
</script>
</body>
</html>
