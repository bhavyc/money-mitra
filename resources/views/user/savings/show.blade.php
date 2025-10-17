<!DOCTYPE html>
<html>
<head>
    <title>Goal Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
        }

        .goal-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin: 20px auto;
            padding: 20px;
            max-width: 600px;
        }

        .goal-card h2 {
            margin: 0 0 10px;
            color: #27ae60;
        }

        .goal-card p {
            margin: 6px 0;
            color: #555;
        }

        .contribution-card {
            background: #fafafa;
            border-left: 4px solid #27ae60;
            margin: 10px 0;
            padding: 10px;
            border-radius: 6px;
        }

        .form-container {
            max-width: 600px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin: 8px 0 4px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #219150;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #2980b9;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>💰 Goal Details</h1>

    <div class="goal-card">
        <h2>{{ $goal->goal_name }}</h2>
        <p><strong>Target:</strong> ₹{{ $goal->target_amount }}</p>
        <p><strong>Saved:</strong> ₹{{ $goal->current_amount }}</p>
        <p><strong>Status:</strong> {{ ucfirst($goal->status) }}</p>
        <p><strong>Target Month:</strong> {{ $goal->target_month }}</p>
    </div>

    <div class="form-container">
        <h2>Contributions</h2>
        @forelse($goal->contributions as $contribution)
            <div class="contribution-card">
                <p><strong>Amount:</strong> ₹{{ $contribution->amount }}</p>
                <p><strong>Date:</strong> {{ $contribution->date }}</p>
                <p><strong>Note:</strong> {{ $contribution->note ?? '—' }}</p>
            </div>
        @empty
            <p style="color:#888;">No contributions yet.</p>
        @endforelse
    </div>

    <div class="form-container">
        <h2>Add Contribution</h2>
        <form method="POST" action="{{ url('account/savings/'.$goal->id.'/contributions') }}">
            @csrf
            <label>Amount:</label>
            <input type="number" name="amount" required>

            <label>Date:</label>
            <input type="date" name="date" required>

            <label>Note:</label>
            <input type="text" name="note">

            <button type="submit">➕ Add Contribution</button>
        </form>
    </div>

    <a class="back-link" href="{{ url('account/savings') }}">⬅ Back to Goals</a>
</body>
</html>
