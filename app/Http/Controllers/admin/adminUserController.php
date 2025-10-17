<?php

 

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Expense;

class adminUserController extends Controller
{
     
    public function index()
{
    $users = User::with(['expenses', 'groups', 'savings']) // savings include
        ->where('role', '!=', 'admin')
        ->withCount('expenses')                // gives expenses_count
        ->withSum('expenses', 'amount')        // gives expenses_sum_amount
        ->paginate(10);

    // Add budget_left for each user
    $users->getCollection()->transform(function ($user) {
        $totalSpent = $user->expenses_sum_amount ?? 0;
        $user->budget_left = ($user->personal_budget ?? 0) - $totalSpent;
        return $user;
    });

    return view('admin.users.index', compact('users'));
}


    // Edit form
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'personal_budget' => 'nullable|numeric|min:0',
        ]);

        $user->update([
            'name'            => $request->name,
            'email'           => $request->email,
            'personal_budget' => $request->personal_budget ?? $user->personal_budget,
        ]);

        // Update budget_left (personal_budget - expenses)
        $totalSpent = Expense::where('user_id', $user->id)->sum('amount');
        $user->budget_left = ($user->personal_budget ?? 0) - $totalSpent;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    // Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    // Show all users of a group
    public function showGroupUsers($groupId)
    {
        $group = \App\Models\Group::with('users')->findOrFail($groupId);

        // Add budget_left info for each user in that group
        $group->users->transform(function ($user) {
            $totalSpent = $user->expenses->where('group_id', $user->pivot->group_id)->sum('amount');
            $user->budget_left = ($user->personal_budget ?? 0) - $totalSpent;
            return $user;
        });

        return view('admin.groups.show', compact('group'));
    }


   public function personalWeeklyAnalytics($userId)
{
    $user = User::findOrFail($userId);

    // Line chart data (total personal expenses per week)
    $weeklyExpenses = Expense::selectRaw('YEARWEEK(expense_date, 1) as week, SUM(amount) as total')
        ->where('user_id', $userId)
        ->whereNull('group_id')
        ->groupBy('week')
        ->orderBy('week', 'asc')
        ->get();

    $weeks = [];
    $totals = [];
    foreach ($weeklyExpenses as $expense) {
        $weeks[] = "Week " . substr($expense->week, 4);
        $totals[] = $expense->total;
    }

    // Pie chart data (latest week by default)
    $latestWeek = $weeklyExpenses->last()->week ?? null;
    $categoryData = [];
    if ($latestWeek) {
        $categoryData = Expense::selectRaw('category, SUM(amount) as total')
            ->where('user_id', $userId)
            ->whereNull('group_id')
            ->whereRaw('YEARWEEK(expense_date, 1) = ?', [$latestWeek])
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();
    }

    return view('admin.users.personal_weekly_analytics', compact('user', 'weeks', 'totals', 'categoryData'));
}
public function personalMonthlyAnalytics($id)
{
    $user = User::findOrFail($id);

    // 📊 Monthly personal expenses (group_id = null)
    $monthlyExpenses = Expense::selectRaw('MONTH(expense_date) as month, YEAR(expense_date) as year, SUM(amount) as total')
        ->where('user_id', $id)
        ->whereNull('group_id')
        ->groupBy('year', 'month')
        ->orderBy('year')
        ->orderBy('month')
        ->get();

    // Format data for line chart
    $labels = [];
    $data = [];

    foreach ($monthlyExpenses as $exp) {
        $labels[] = date("M Y", mktime(0, 0, 0, $exp->month, 1, $exp->year)); // e.g. Jan 2025
        $data[] = $exp->total;
    }

    // 🥧 Category-wise personal expenses
    $categoryExpenses = Expense::selectRaw('category, SUM(amount) as total')
        ->where('user_id', $id)
        ->whereNull('group_id')
        ->groupBy('category')
        ->get();

    $categories = $categoryExpenses->pluck('category');
    $categoryData = $categoryExpenses->pluck('total');

    return view('admin.users.personal_monthly_analytics', compact(
        'user',
        'labels',
        'data',
        'categories',
        'categoryData'
    ));
}
public function personalYearlyAnalytics($id)
{
    $user = User::findOrFail($id);

    // Yearly totals (personal expenses only)
    $yearlyExpenses = Expense::selectRaw('YEAR(expense_date) as year, SUM(amount) as total')
        ->where('user_id', $id)
        ->whereNull('group_id')
        ->groupBy('year')
        ->orderBy('year')
        ->get();

    $years = $yearlyExpenses->pluck('year')->toArray();
    $totals = $yearlyExpenses->pluck('total')->toArray();

    // Category breakdown (all years combined)
    $categoryData = Expense::selectRaw("
            CASE WHEN category IS NULL OR category = '' THEN 'Uncategorized' 
            ELSE category END as category,
            SUM(amount) as total
        ")
        ->where('user_id', $id)
        ->whereNull('group_id')
        ->groupBy('category')
        ->pluck('total', 'category')
        ->toArray();

    $categories = array_keys($categoryData);
    $categoryValues = array_values($categoryData);

    return view('admin.users.personal_yearly_analytics', compact(
        'user',
        'years',
        'totals',
        'categories',
        'categoryValues'
    ));
}

}
