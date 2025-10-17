<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Saving Goal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">✏️ Edit Saving Goal</h1>

    <div class="card shadow-sm p-4">
        <form action="{{ route('admin.savings.update', $goal->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="goal_name" class="form-label">Goal Name</label>
                <input type="text" name="goal_name" id="goal_name" class="form-control" value="{{ old('goal_name', $goal->goal_name) }}" required>
            </div>

            <div class="mb-3">
                <label for="target_amount" class="form-label">Target Amount</label>
                <input type="number" name="target_amount" id="target_amount" class="form-control" value="{{ old('target_amount', $goal->target_amount) }}" required>
            </div>

            <div class="mb-3">
                <label for="target_month" class="form-label">Target Month</label>
                <input type="date" name="target_month" id="target_month" class="form-control" value="{{ old('target_month', $goal->target_month) }}" required>
            </div>

            <button type="submit" class="btn btn-success">💾 Save Changes</button>
            <a href="{{ route('admin.savings.show', $goal->id) }}" class="btn btn-secondary">⬅ Cancel</a>
        </form>
    </div>
</div>

</body>
</html>
