<!DOCTYPE html>
<html>
<head>
    <title>Create Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 700px;">
        <h2 class="mb-4">Create New Group</h2>
        <form action="{{ route('admin.groups.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Group Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Created By (Admin/Creator)</label>
                    <select name="created_by" class="form-select" required>
                        <option value="">Select User</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Budget (₹)</label>
                    <input type="number" name="budget" class="form-control" step="0.01" value="0">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select" required>
                    <option value="expense">Expense</option>
                    <option value="income">Income</option>
                    <option value="loans">Loans</option>
                    <option value="investment">Investment</option>
                </select>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_communal" value="1" id="is_communal">
                <label class="form-check-label" for="is_communal">Communal Group (Shared Fund)</label>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="permanent" value="1" id="permanent">
                <label class="form-check-label" for="permanent">Permanent Group</label>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Group</button>
            <a href="{{ route('admin.groups.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>