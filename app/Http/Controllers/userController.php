<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;    
use App\Models\Group;
use App\Models\Expense;
use Carbon\Carbon; 
use DB;
class userController extends Controller
{
    // public function index()
    // {
           
    //     $user = Auth::user();

         
    //     $groups = $user->groups()->with('users')->get();

       
    //     $members = $groups->pluck('users')->flatten();

        
    //     $uniqueMembers = $members->unique('id')->reject(function ($member) use ($user) {
    //         return $member->id === $user->id;
    //     });

       
    //     return view('index', ['members' => $uniqueMembers]);
    // }
     
public function index()
{
    
    $user = Auth::user();

$groups = $user->groups()
    ->with(['users' => function ($userQuery) {
        $userQuery->with(['expenses' => function ($expenseQuery) {
            
        }]);
    }])
    ->get();

 
    
$groups->each(function ($group) {
    $group->users->each(function ($member) use ($group) {
        $member->setRelation('expenses', 
            $member->expenses->where('group_id', $group->id)
             
        );
    });
});
  
    // $user = Auth::user();

    
    // $groups = $user->groups()->with(['users'])->get();
     
    return view('index', ['groups' => $groups]);
}



 public function showBudgetForm()
    {
        $user = Auth::user();
        return view('personal_budget', compact('user'));
    }

    // public function updateBudget(Request $request)
    // {
    //     $request->validate([
    //         'personal_budget' => 'required|numeric|min:0',
    //     ]);

    //     $user = Auth::user();
    //     $user->personal_budget = $request->personal_budget;
    //     $user->save();

    //     return redirect()->route('budget.form')->with('success', 'Personal budget updated successfully!');
    // }
    // }
 
public function updateBudget(Request $request)
{
    $request->validate([
        'personal_budget' => 'required|numeric|min:0',
    ]);

    $user = Auth::user();

    // Agar pehli baar budget set kar raha hai
    if ($user->budget_left == null || $user->budget_left == 0) {
        $user->personal_budget = $request->personal_budget;
        $user->budget_left = $request->personal_budget; // ✅ initialize same as budget
    } else {
        // Agar budget update kar raha hai, toh proportionally adjust karna
        $difference = $request->personal_budget - $user->personal_budget;
        $user->personal_budget = $request->personal_budget;
        $user->budget_left += $difference; // ✅ adjust existing left
        if ($user->budget_left < 0) {
            $user->budget_left = 0; // prevent negative
        }
    }

    $user->save();

    return redirect()->route('budget.form')->with('success', 'Personal budget updated successfully!');
 
}
   
     public function monthlyAnalytics()
    {
        $user = Auth::user();

        // Get all personal expenses (group_id IS NULL)
        $personalExpenses = Expense::where('user_id', $user->id)
            ->whereNull('group_id')
            ->get();

        // Monthly Expense Trend (Line Chart)
        $currentYear = Carbon::now()->year;
        $expenseTrendLabels = [];
        $expenseTrendData = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthExpenses = $personalExpenses->where('expense_date', '>=', Carbon::create($currentYear, $month, 1))
                ->where('expense_date', '<=', Carbon::create($currentYear, $month, Carbon::create($currentYear, $month, 1)->daysInMonth))
                ->sum('amount');

            $expenseTrendLabels[] = Carbon::create()->month($month)->format('M'); // Jan, Feb...
            $expenseTrendData[] = $monthExpenses;
        }

        // Category Breakdown (Pie Chart)
        $categoryTotals = $personalExpenses
            ->groupBy('category')
            ->map(function ($expenses, $category) {
                return $expenses->sum('amount');
            });

        $categoryLabels = $categoryTotals->keys();
        $categoryData = $categoryTotals->values();

        // Other summary info
        $budget = $user->personal_budget ?? 0;
        $totalExpenses = $personalExpenses->sum('amount');
        $totalGroups = $user->groups()->count(); // for info only
        $totalSplits = 0; // if you track splits for personal expenses, else leave 0

        return view('user.monthly-analytics', [
            'expenseTrendLabels' => $expenseTrendLabels,
            'expenseTrendData' => $expenseTrendData,
            'categoryLabels' => $categoryLabels,
            'categoryTotals' => $categoryData,
            'budget' => $budget,
            'totalExpenses' => $totalExpenses,
            'totalGroups' => $totalGroups,
            'totalSplits' => $totalSplits,
        ]);
    }
 

   

public function weeklyAnalytics()
{
    $user = Auth::user();

    // Get user's personal expenses (group_id null) in the current week
    $expenses = Expense::where('user_id', $user->id)
        ->whereNull('group_id')
        ->whereBetween('expense_date', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])
        ->get();

    // Group by day for line chart
    $weeklyGrouped = $expenses->groupBy(function($e) {
        return Carbon::parse($e->expense_date)->format('Y-m-d');
    });

    $weeklyLabels = $weeklyGrouped->keys()->toArray();
    $weeklyData = $weeklyGrouped->map(fn($day) => $day->sum('amount'))->values()->toArray();

    // Group by category for pie chart
    $categoryGrouped = $expenses->groupBy('category');
    $categoryLabels = $categoryGrouped->keys()->toArray();
    $categoryTotals = $categoryGrouped->map(fn($c) => $c->sum('amount'))->values()->toArray();

    return view('user.weekly-analytics', compact(
        'weeklyLabels', 'weeklyData', 'categoryLabels', 'categoryTotals'
    ));
}


public function yearlyAnalytics()
{
    $user = Auth::user();

    // Get all personal expenses of the user in the current year
    $expenses = Expense::where('user_id', $user->id)
        ->whereNull('group_id')
        ->whereYear('expense_date', Carbon::now()->year)
        ->get();

    // Monthly trend (Line Chart)
    $year = Carbon::now()->year;
    $labels = [];
    $data = [];

    for ($month = 1; $month <= 12; $month++) {
        $monthExpenses = $expenses->filter(function($expense) use ($year, $month) {
            return Carbon::parse($expense->expense_date)->year == $year &&
                   Carbon::parse($expense->expense_date)->month == $month;
        })->sum('amount');

        $labels[] = Carbon::create()->month($month)->format('M'); // Jan, Feb...
        $data[] = $monthExpenses;
    }

    // Category-wise (Pie Chart)
    $categoryTotals = $expenses->groupBy('category')->map(fn($cat) => $cat->sum('amount'));
    $categoryLabels = $categoryTotals->keys();
    $categoryData = $categoryTotals->values();

    return view('user.yearly-analytics', [
        'labels' => $labels,
        'data' => $data,
        'categoryLabels' => $categoryLabels,
        'categoryData' => $categoryData
    ]);
}

}

 