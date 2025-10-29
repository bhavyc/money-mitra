@php
    $errors = $errors ?? session('errors') ?? new \Illuminate\Support\ViewErrorBag;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@lang('Admin Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    body { background: linear-gradient(135deg, #e8f5e9, #f1f8e9); font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
    .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background: linear-gradient(to bottom, #2e7d32, #66bb6a); padding-top: 60px; box-shadow: 2px 0 12px rgba(0,0,0,0.1); }
    .sidebar a { display: flex; align-items: center; gap: 10px; padding: 14px 24px; color: #e8f5e9; text-decoration: none; transition: all 0.3s ease; }
    .sidebar a i { font-size: 18px; transition: transform 0.3s ease; }
    .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.1); color: #fff; border-left: 5px solid #a5d6a7; padding-left: 30px; }
    .sidebar a:hover i { transform: scale(1.1); }
    .navbar { background: linear-gradient(to right, #ffffff, #e8f5e9); border-bottom: 1px solid #c8e6c9; z-index: 1050; }
    .content { padding: 30px; margin-top: 70px; }
    @media (min-width: 768px) { .content { margin-left: 260px; } }
    .card { border: none; border-radius: 16px; background: linear-gradient(145deg, #ffffff, #dcedc8); box-shadow: 0 6px 20px rgba(0,0,0,0.05); transition: transform 0.4s ease, box-shadow 0.4s ease; animation: fadeIn 0.8s ease-in-out; }
    .card:hover { transform: translateY(-5px) scale(1.015); box-shadow: 0 14px 28px rgba(0,0,0,0.08); }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .card h4 { color: #2e7d32; font-weight: bold; }
    .card small { color: #555; }
    h6 { font-weight: 600; margin-bottom: 16px; color: #2e7d32; }
    canvas { background-color: #fff; border-radius: 12px; padding: 10px; }
    .sidebar select { display: block; padding: 10px 15px; color: #fff; background-color: #388e3c; border: none; width: 100%; text-align: left; border-left: 4px solid transparent; background-image: url('data:image/svg+xml;charset=UTF-8,<svg fill="%23ffffff" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>'); background-repeat: no-repeat; background-position: right 10px center; background-size: 16px; padding-right: 30px; font-size: 16px; cursor: pointer; }
    .sidebar select:hover, .sidebar select:focus { background-color: #2e7d32; border-left: 4px solid #a5d6a7; outline: none; }
  </style>
</head>
<body>

<!-- Desktop Sidebar -->
<div class="sidebar d-none d-md-block">
  <a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a>
  <a href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Users</a>
  <a href="{{ route('admin.groups.index') }}"><i class="bi bi-collection"></i> Groups</a>
  <a href="{{ route('admin.group-members.index') }}"><i class="bi bi-person-lines-fill"></i> Group Members</a>
  
  <!-- <hr class="mx-4" style="border-color: rgba(255,255,255,0.2);"> -->

  <!-- Financial Modules -->
  <a href="{{ route('admin.expenses.index') }}"><i class="bi bi-wallet2"></i> Expenses</a>
  <a href="{{ route('admin.incomes.index') }}"><i class="bi bi-cash-stack"></i> Incomes</a>
  <a href="{{ route('admin.savings.index') }}"><i class="bi bi-piggy-bank"></i> Savings Goals</a>
  <a href="{{ route('admin.loans.index') }}"><i class="bi bi-bank"></i> Loans</a>
  <a href="{{ route('admin.investments.index') }}"><i class="bi bi-graph-up"></i> Investments</a>
  
  
  
  <!-- Other Modules -->
  {{-- === NAYA LINK ADD KIYA GAYA === --}}
   

  
 
  </div>  

<!-- Mobile Sidebar -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title text-success">Admin Panel</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body p-0">
    <div class="sidebar bg-transparent h-100">
      <a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a>
      <a href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Users</a>
      <a href="{{ route('admin.groups.index') }}"><i class="bi bi-collection"></i> Groups</a>
      <a href="{{ route('admin.group-members.index') }}"><i class="bi bi-person-lines-fill"></i> Group Members</a>

      <hr class="mx-4" style="border-color: rgba(255,255,255,0.2);">

      <!-- Financial Modules -->
      <a href="{{ route('admin.expenses.index') }}"><i class="bi bi-wallet2"></i> Expenses</a>
      <a href="{{ route('admin.incomes.index') }}"><i class="bi bi-cash-stack"></i> Incomes</a>
      <a href="{{ route('admin.savings.index') }}"><i class="bi bi-piggy-bank"></i> Savings Goals</a>
      <a href="{{ route('admin.loans.index') }}"><i class="bi bi-bank"></i> Loans</a>
      <a href="{{ route('admin.investments.index') }}"><i class="bi bi-graph-up"></i> Investments</a>
      
      <hr class="mx-4" style="border-color: rgba(255,255,255,0.2);">

      <!-- Other Modules -->
      {{-- === NAYA LINK ADD KIYA GAYA === --}}
     
      
      <a href="{{-- route('reports.index') --}}"><i class="bi bi-file-earmark-text"></i> Reports</a>
      <a href="/admin/apis"><i class="bi bi-code-slash"></i> APIs</a>
    </div>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar fixed-top shadow-sm px-3">
  <div class="container-fluid">
    <button class="btn btn-outline-success d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
      <i class="bi bi-list"></i>
    </button>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="fw-semibold text-success">👤 {{ Auth::guard('admin')->user()->name ?? 'Admin' }}</span>
      <form method="GET" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-success btn-sm">
          <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      </form>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="content">

  <!-- Display Errors -->
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
      <div class="card p-4 text-center">
        <small class="text-muted">Total Users</small>
        <h4>{{ $totalUsers }}</h4>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="card p-4 text-center">
        <small class="text-muted">Total Expenses</small>
        <h4>{{ number_format($totalExpenses) }}</h4>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="card p-4 text-center">
        <small class="text-muted">Groups</small>
        <h4>{{ $totalGroups }}</h4>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="card p-4 text-center">
        <small class="text-muted">Active Splits</small>
        <h4>{{ $totalSplits }}</h4>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card p-4">
        <h6>📈 Expense Trend</h6>
        <canvas id="lineChart"></canvas>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card p-4">
        <h6>📊 Category Breakdown</h6>
        <canvas id="pieChart"></canvas>
      </div>
    </div>
  </div>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const lineCtx = document.getElementById('lineChart').getContext('2d');
  new Chart(lineCtx, {
    type: 'line',
    data: {
      labels: @json($expenseTrendLabels),
      datasets: [{
        label: 'Expenses',
        data: @json($expenseTrendData),
        backgroundColor: 'rgba(76, 175, 80, 0.2)',
        borderColor: '#2e7d32', // Added for better visibility
        fill: true, // Changed to true for area chart effect
        borderWidth: 2, // Added for line visibility
        tension: 0.4,
        pointRadius: 5,
        pointHoverRadius: 8,
        pointBackgroundColor: '#2e7d32',
        pointBorderColor: '#ffffff',
      }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, animation: { duration: 1500, easing: 'easeOutCubic' } }
  });

  const pieCtx = document.getElementById('pieChart').getContext('2d');
  new Chart(pieCtx, {
    type: 'doughnut',
    data: {
      labels: @json($categoryLabels),
      datasets: [{ data: @json($categoryData), backgroundColor: ['#2e7d32','#66bb6a','#a5d6a7','#c8e6c9', '#81c784'], borderWidth: 1 }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } }, animation: { animateScale: true, animateRotate: true } }
  });
</script>

</body>
</html>