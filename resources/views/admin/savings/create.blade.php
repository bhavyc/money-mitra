<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Saving Goal - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">Create New Saving Goal</h1>

    

    <form action="{{ route('admin.savings.store') }}" method="POST" class="card p-4 shadow-sm bg-white">
        @csrf

        {{-- Select User --}}
        <div class="mb-3">
            <label for="user_id" class="form-label">Select User</label>
            <select name="user_id" id="user_id" class="form-select" required>
                <option value="">-- Choose User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
           
        </div>

        {{-- Goal Name --}}
        <div class="mb-3">
            <label for="goal_name" class="form-label">Goal Name</label>
            <input type="text" name="goal_name" id="goal_name" class="form-control"
                   value="{{ old('goal_name') }}" required>
            
        </div>

        {{-- Target Amount --}}
        <div class="mb-3">
            <label for="target_amount" class="form-label">Target Amount</label>
            <input type="number" name="target_amount" id="target_amount" class="form-control" step="0.01"
                   value="{{ old('target_amount') }}" required>
            
        </div>

        {{-- Target Month --}}
        <div class="mb-3">
            <label for="target_month" class="form-label">Target Month</label>
            <input type="month" name="target_month" id="target_month" class="form-control"
                   value="{{ old('target_month') }}" required>
           
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">✅ Create Goal</button>
            <a href="{{ route('admin.savings.index') }}" class="btn btn-secondary">⬅ Back</a>
        </div>
    </form>
</div>

</body>
</html>
