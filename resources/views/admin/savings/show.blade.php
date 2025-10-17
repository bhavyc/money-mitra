<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saving Goal Details - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 12px;
        }
        .btn-sm {
            margin-right: 5px;
        }
    </style>
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4"> Saving Goal Details</h1>

    <!-- Goal Details Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4>{{ $goal->goal_name }}</h4>
            <p><strong>User:</strong> {{ $goal->user->name ?? 'Unknown' }}</p>
            <p><strong>Target Amount:</strong> ₹{{ number_format($goal->target_amount, 2) }}</p>
            <p><strong>Target Month:</strong> {{ $goal->target_month }}</p>

            <!-- Action Buttons -->
            <div class="mt-3">
                <a href="{{ route('admin.savings.edit', $goal->id) }}" class="btn btn-warning btn-sm"> Edit</a>

                <form action="{{ route('admin.savings.destroy', $goal->id) }}" method="POST" style="display:inline-block;" 
                      onsubmit="return confirm('Are you sure you want to delete this goal?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">  Delete</button>
                </form>

                <!-- Add Contribution Button -->
                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addContributionModal">
                    Add Contribution
                </button>

                <a href="{{ route('admin.savings.index') }}" class="btn btn-secondary btn-sm">  Back to All Goals</a>
            </div>
        </div>
    </div>

    <!-- Contributions Table -->
    <h5> Contributions</h5>
    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($goal->contributions as $contribution)
                        <tr>
                            <td>{{ $contribution->id }}</td>
                            <td>₹{{ number_format($contribution->amount, 2) }}</td>
                            <td>{{ $contribution->date->format('d M Y') }}</td>
                            <td>{{ $contribution->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No contributions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal for Add Contribution -->
<div class="modal fade" id="addContributionModal" tabindex="-1" aria-labelledby="addContributionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.savings.contributions.store', $goal->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addContributionModalLabel">Add Contribution</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Amount (₹)</label>
                        <input type="number" name="amount" step="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note (Optional)</label>
                        <textarea name="note" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"> Save Contribution</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
