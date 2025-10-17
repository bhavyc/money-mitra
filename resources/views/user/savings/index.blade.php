<!DOCTYPE html>
<html>
<head>
    <title>Savings Goals</title>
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
            margin: 15px auto;
            padding: 20px;
            max-width: 600px;
        }

        .goal-card h3 {
            margin: 0 0 10px;
            color: #27ae60;
        }

        .goal-card p {
            margin: 5px 0;
            color: #555;
        }

        .progress-bar {
            background: #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            height: 20px;
            margin: 8px 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #27ae60, #2ecc71);
            text-align: right;
            color: white;
            font-size: 12px;
            line-height: 20px;
            padding-right: 5px;
        }

        a.view-link {
            display: inline-block;
            margin-top: 8px;
            color: #2980b9;
            text-decoration: none;
            font-weight: bold;
        }
        a.view-link:hover {
            text-decoration: underline;
        }

        hr {
            margin: 40px 0;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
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
    </style>
</head>
<body>
    <h1>💰 My Savings Goals</h1>

    {{-- List goals --}}
    @forelse($savings as $goal)
        <div class="goal-card">
            <h3>{{ $goal->goal_name }}</h3>
            <p><strong>Target:</strong> ₹{{ $goal->target_amount }}</p>
            <p><strong>Saved:</strong> ₹{{ $goal->current_amount }}</p>
            <p><strong>Target Month:</strong> {{ $goal->target_month }}</p>
            <p><strong>Status:</strong> {{ ucfirst($goal->status) }}</p>

            {{-- Progress bar --}}
            @php 
                $progress = $goal->target_amount > 0 
                    ? ($goal->current_amount / $goal->target_amount) * 100 
                    : 0;
                $progress = $progress > 100 ? 100 : $progress;
            @endphp

            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $progress }}%">
                    {{ number_format($progress, 2) }}%
                </div>
            </div>

            <a class="view-link" href="{{ url('account/savings/'.$goal->id) }}">
                ➡ View Contributions
            </a>
        </div>
    @empty
        <p style="text-align:center; color:#888;">No savings goals yet. Create one below!</p>
    @endforelse

    <hr>

    <div class="form-container">
        <h2>Create New Goal</h2>
        <form method="POST" action="{{ url('/account/savings') }}">
            @csrf
            <label>Goal Name:</label>
            <input type="text" name="goal_name" required>

            <label>Target Amount:</label>
            <input type="number" name="target_amount" required>

            <label>Target Month (YYYY-MM):</label>
            <input type="month" name="target_month" required>

            <button type="submit">➕ Create Goal</button>
        </form>
    </div>
</body>
</html>
