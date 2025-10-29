<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class userController extends Controller
{
    // public function groups()
    // {
    //     $user = Auth::user();

    //     $groups = $user->groups()
    //         ->with(['users' => function ($userQuery) {
    //             $userQuery->with('expenses');
    //         }])
    //         ->get();

    //     $groups->each(function ($group) {
    //         $group->users->each(function ($member) use ($group) {
    //             $member->setRelation('expenses', 
    //                 $member->expenses->where('group_id', $group->id)
    //             );
    //         });
    //     });

    //     return response()->json([
    //         'success' => true,
    //         'groups' => $groups
    //     ]);
    // }
    
    // public function updateBudget(Request $request) {
    //     $request->validate([
    //     'total' => 'required|numeric|min:0',
    //     'categories' => 'required|array',
    //     'categories.*' => 'numeric|min:0', // Validates that each value in the categories map is a number
    //     ]);
        
    //     $user = $request->user();
        
    //     // Directly save the validated JSON object to the user's budget column.
    //     $user->budget = $request->all();
    //     $user->save();
        
    //     return response()->json([
    //     'success' => true,
    //     'message' => 'Personal budget updated successfully',
    //     'user' => $user // Return the full updated user object
    //     ]);
    //     }
    // /**
    //  * GET /api/user/analytics/monthly
    //  */
    // public function monthlyAnalytics()
    // {
    //     $user = Auth::user();
    //     $personalExpenses = Expense::where('user_id', $user->id)
    //         ->whereNull('group_id')
    //         ->get();

    //     $currentYear = Carbon::now()->year;
    //     $expenseTrendLabels = [];
    //     $expenseTrendData = [];

    //     for ($month = 1; $month <= 12; $month++) {
    //         $monthExpenses = $personalExpenses
    //             ->where('expense_date', '>=', Carbon::create($currentYear, $month, 1))
    //             ->where('expense_date', '<=', Carbon::create($currentYear, $month, Carbon::create($currentYear, $month, 1)->daysInMonth))
    //             ->sum('amount');

    //         $expenseTrendLabels[] = Carbon::create()->month($month)->format('M');
    //         $expenseTrendData[] = $monthExpenses;
    //     }

    //     $categoryTotals = $personalExpenses
    //         ->groupBy('category')
    //         ->map(fn($expenses) => $expenses->sum('amount'));

    //     return response()->json([
    //         'success' => true,
    //         'expenseTrendLabels' => $expenseTrendLabels,
    //         'expenseTrendData' => $expenseTrendData,
    //         'categoryLabels' => $categoryTotals->keys(),
    //         'categoryTotals' => $categoryTotals->values(),
    //         'budget' => $user->personal_budget ?? 0,
    //         'totalExpenses' => $personalExpenses->sum('amount')
    //     ]);
    // }

    // /**
    //  * GET /api/user/analytics/weekly
    //  */
    // public function weeklyAnalytics()
    // {
    //     $user = Auth::user();
    //     $expenses = Expense::where('user_id', $user->id)
    //         ->whereNull('group_id')
    //         ->whereBetween('expense_date', [
    //             Carbon::now()->startOfWeek(),
    //             Carbon::now()->endOfWeek()
    //         ])
    //         ->get();

    //     $weeklyGrouped = $expenses->groupBy(fn($e) => Carbon::parse($e->expense_date)->format('Y-m-d'));
    //     $weeklyLabels = $weeklyGrouped->keys()->toArray();
    //     $weeklyData = $weeklyGrouped->map(fn($day) => $day->sum('amount'))->values()->toArray();

    //     $categoryGrouped = $expenses->groupBy('category');
    //     $categoryLabels = $categoryGrouped->keys()->toArray();
    //     $categoryTotals = $categoryGrouped->map(fn($c) => $c->sum('amount'))->values()->toArray();

    //     return response()->json([
    //         'success' => true,
    //         'weeklyLabels' => $weeklyLabels,
    //         'weeklyData' => $weeklyData,
    //         'categoryLabels' => $categoryLabels,
    //         'categoryTotals' => $categoryTotals
    //     ]);
    // }

    // /**
    //  * GET /api/user/analytics/yearly
    //  */
    // public function yearlyAnalytics()
    // {
    //     $user = Auth::user();
    //     $expenses = Expense::where('user_id', $user->id)
    //         ->whereNull('group_id')
    //         ->whereYear('expense_date', Carbon::now()->year)
    //         ->get();

    //     $labels = [];
    //     $data = [];
    //     $year = Carbon::now()->year;

    //     for ($month = 1; $month <= 12; $month++) {
    //         $monthExpenses = $expenses
    //             ->filter(fn($e) => Carbon::parse($e->expense_date)->year == $year &&
    //                               Carbon::parse($e->expense_date)->month == $month)
    //             ->sum('amount');

    //         $labels[] = Carbon::create()->month($month)->format('M');
    //         $data[] = $monthExpenses;
    //     }

    //     $categoryTotals = $expenses->groupBy('category')->map(fn($cat) => $cat->sum('amount'));

    //     return response()->json([
    //         'success' => true,
    //         'labels' => $labels,
    //         'data' => $data,
    //         'categoryLabels' => $categoryTotals->keys(),
    //         'categoryData' => $categoryTotals->values()
    //     ]);
    // }

      public function groups()
    {
        $user = Auth::user();

        $groups = $user->groups()
            ->with(['users' => function ($userQuery) {
                $userQuery->with('expenses');
            }])
            ->get();

        $groups->each(function ($group) {
            $group->users->each(function ($member) use ($group) {
                $member->setRelation('expenses', 
                    $member->expenses->where('group_id', $group->id)
                );
            });
        });

        return response()->json([
            'success' => true,
            'groups' => $groups
        ]);
    }
    
    public function updateBudget(Request $request) {
        $request->validate([
        'total' => 'required|numeric|min:0',
        'categories' => 'required|array',
        'categories.*' => 'numeric|min:0', // Validates that each value in the categories map is a number
        ]);
        
        $user = $request->user();
        
        // Directly save the validated JSON object to the user's budget column.
        $user->budget = $request->all();
        $user->save();
        
        return response()->json([
        'success' => true,
        'message' => 'Personal budget updated successfully',
        'user' => $user // Return the full updated user object
        ]);
        }
    /**
     * GET /api/user/analytics/monthly
     */
    public function monthlyAnalytics()
    {
        $user = Auth::user();
        $personalExpenses = Expense::where('user_id', $user->id)
            ->whereNull('group_id')
            ->get();

        $currentYear = Carbon::now()->year;
        $expenseTrendLabels = [];
        $expenseTrendData = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthExpenses = $personalExpenses
                ->where('expense_date', '>=', Carbon::create($currentYear, $month, 1))
                ->where('expense_date', '<=', Carbon::create($currentYear, $month, Carbon::create($currentYear, $month, 1)->daysInMonth))
                ->sum('amount');

            $expenseTrendLabels[] = Carbon::create()->month($month)->format('M');
            $expenseTrendData[] = $monthExpenses;
        }

        $categoryTotals = $personalExpenses
            ->groupBy('category')
            ->map(fn($expenses) => $expenses->sum('amount'));

        return response()->json([
            'success' => true,
            'expenseTrendLabels' => $expenseTrendLabels,
            'expenseTrendData' => $expenseTrendData,
            'categoryLabels' => $categoryTotals->keys(),
            'categoryTotals' => $categoryTotals->values(),
            'budget' => $user->personal_budget ?? 0,
            'totalExpenses' => $personalExpenses->sum('amount')
        ]);
    }

    /**
     * GET /api/user/analytics/weekly
     */
    public function weeklyAnalytics()
    {
        $user = Auth::user();
        $expenses = Expense::where('user_id', $user->id)
            ->whereNull('group_id')
            ->whereBetween('expense_date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->get();

        $weeklyGrouped = $expenses->groupBy(fn($e) => Carbon::parse($e->expense_date)->format('Y-m-d'));
        $weeklyLabels = $weeklyGrouped->keys()->toArray();
        $weeklyData = $weeklyGrouped->map(fn($day) => $day->sum('amount'))->values()->toArray();

        $categoryGrouped = $expenses->groupBy('category');
        $categoryLabels = $categoryGrouped->keys()->toArray();
        $categoryTotals = $categoryGrouped->map(fn($c) => $c->sum('amount'))->values()->toArray();

        return response()->json([
            'success' => true,
            'weeklyLabels' => $weeklyLabels,
            'weeklyData' => $weeklyData,
            'categoryLabels' => $categoryLabels,
            'categoryTotals' => $categoryTotals
        ]);
    }

    /**
     * GET /api/user/analytics/yearly
     */
    public function yearlyAnalytics()
    {
        $user = Auth::user();
        $expenses = Expense::where('user_id', $user->id)
            ->whereNull('group_id')
            ->whereYear('expense_date', Carbon::now()->year)
            ->get();

        $labels = [];
        $data = [];
        $year = Carbon::now()->year;

        for ($month = 1; $month <= 12; $month++) {
            $monthExpenses = $expenses
                ->filter(fn($e) => Carbon::parse($e->expense_date)->year == $year &&
                                  Carbon::parse($e->expense_date)->month == $month)
                ->sum('amount');

            $labels[] = Carbon::create()->month($month)->format('M');
            $data[] = $monthExpenses;
        }

        $categoryTotals = $expenses->groupBy('category')->map(fn($cat) => $cat->sum('amount'));

        return response()->json([
            'success' => true,
            'labels' => $labels,
            'data' => $data,
            'categoryLabels' => $categoryTotals->keys(),
            'categoryData' => $categoryTotals->values()
        ]);
    }
}
