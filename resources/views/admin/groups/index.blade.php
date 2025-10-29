<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>All Groups</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet"> {{-- Icons ke liye add kiya --}}

  <style>
    body {
      background-color: #f0f4f8;
      font-family: 'Segoe UI', sans-serif;
      padding: 2rem;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .table th, .table td {
      vertical-align: middle;
      text-align: center;
    }
    .table-hover tbody tr:hover {
      background-color: #e6f7ea;
      transition: 0.3s ease-in-out;
    }
    .btn-success {
      background-color: #28a745;
      border-color: #28a745;
      transition: 0.3s ease-in-out;
    }
    .btn-success:hover {
      background-color: #218838;
      transform: scale(1.05);
    }
    .badge {
      font-size: 0.85rem;
      padding: 0.35em 0.65em;
    }
    .fade-in {
      animation: fadeIn 0.6s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<div class="container fade-in">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-success fw-bold">All Groups</h3>
    <div> {{-- Div add kiya for better alignment --}}
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
        <!-- <a href="{{ route('admin.groups.create') }}" class="btn btn-success">+ Add Group</a> -->
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card p-3 bg-white">
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle">
        <thead class="table-success text-dark">
          <tr>
            <th>#</th>
            <th>Group Name</th>
            {{-- Description column ko kam important hone ki vajah se hata raha hoon, aap chahein to rakh sakte hain --}}
            {{-- <th>Description</th> --}} 
            <th>Created By</th>
            <th>Users</th>
            <th>Budget</th>
            <!-- NAYA COLUMN: Total Spent -->
            <th>Total Spent</th>
            <th>Category</th>
            <!-- NAYA COLUMN: Type (Communal/Standard) -->
            <th>Type</th>
            <th>Permanent</th>
            <th>Analytics</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($groups as $key => $group)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $group->name }}</td>
            {{-- <td>{{ $group->description }}</td> --}}
            <td>{{ $group->creator->name ?? 'N/A' }}</td>

            <!-- Users Column (Updated Logic) -->
            <td>
              {{-- Ab yeh withCount se aaye hue 'users_count' ka istemaal karega --}}
              <span class="badge bg-info text-dark">{{ $group->users_count ?? '0' }}</span>
            </td>

            <td>
              @if(!is_null($group->budget))
                ₹{{ number_format($group->budget, 2) }}
              @else
                <span class="text-muted">Not Set</span>
              @endif
            </td>
            
            <!-- NAYA COLUMN: Total Spent -->
            <td>
              <span class="text-danger fw-bold">₹{{ number_format($group->expenses_sum_amount ?? 0, 2) }}</span>
            </td>
            
            <td>{{ ucfirst($group->category) ?? 'N/A' }}</td>

            <!-- NAYA COLUMN: Type (Communal/Standard) -->
            <td>
              @if($group->is_communal)
                <span class="badge bg-success" title="Shared Fund Model"><i class="bi bi-wallet2"></i>Family</span>
              @else
                <span class="badge bg-secondary" title="Individual Splitting Model"><i class="bi bi-arrow-left-right"></i> Standard</span>
              @endif
            </td>

            <td>
              @if($group->permanent)
                <span class="badge bg-primary">Yes</span>
              @else
                <span class="badge bg-secondary">No</span>
              @endif
            </td>

            <!-- Analytics Column -->
            <td>
              <a href="{{ route('admin.groups.analytics', $group->id) }}" class="btn btn-outline-info btn-sm mb-1">📊 Weekly</a>
              <a href="{{ route('admin.groups.monthly_analytics', $group->id) }}" class="btn btn-outline-warning btn-sm mb-1">📈 Monthly</a>
              <a href="{{ route('admin.groups.yearly_analytics_group', $group->id) }}" class="btn btn-outline-primary btn-sm">📉 Yearly</a>
            </td> 

            <!-- Actions Column -->
            <td>
              {{-- Details button add kiya --}}
              <a href="{{ route('admin.groups.show', $group->id) }}" class="btn btn-outline-dark btn-sm mb-1">Details</a>
              <a href="{{ route('admin.groups.edit', $group->id) }}" class="btn btn-outline-primary btn-sm mb-1">Edit</a>
              {{-- Weekly Expenses button ko Analytics ke andar hi cover kar liya gaya hai, isliye hata raha hoon --}}
              {{-- <a href="{{ route('admin.groups.user_weekly_expenses', $group->id) }}" class="btn btn-outline-success btn-sm mb-1">Weekly Expenses</a> --}}
              <form action="{{ route('admin.groups.destroy', $group->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this group?')">Delete</button>
              </form>
            </td>
          </tr>
          @endforeach

          @if ($groups->isEmpty())
            <tr>
              <td colspan="11" class="text-center text-muted">No groups found.</td>
            </tr>
          @endif
        </tbody>
      </table>
      <div class="d-flex justify-content-center mt-3">
  {{ $groups->links('pagination::bootstrap-5') }}
</div>
    </div>
  </div>
</div>

</body>
</html>