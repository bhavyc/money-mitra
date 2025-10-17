<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Expense;
use App\Models\Group;
use App\Models\Split;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    // ... index() and create() methods are unchanged ...
    public function index()
    {
        $user = Auth::user();

        $expenses = Expense::where('user_id', $user->id)
            ->with('group')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'expenses' => $expenses
        ]);
    }

    public function create()
    {
        $userId = auth()->id();

        $groups = Group::whereHas('users', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();

        return response()->json([
            'success' => true,
            'groups' => $groups
        ]);
    }

    // ---------------- STORE EXPENSE (UPDATED) ----------------
    public function store(Request $request)
    {
        $rules = [
            'user_id' => 'required|exists:users,id',
            'group_id' => 'nullable|exists:groups,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'category' => 'required|string|max:100',
            'status' => 'required|in:pending,approved,rejected',
        ];

        if ($request->group_id) {
            $rules['method'] = 'required|in:equal,unequal,percentage,shares,adjustment';
            $rules['splits'] = 'required|array';
        }

        $request->validate($rules);

        DB::beginTransaction();

        try {
            // ✅ Create Expense
            $expense = Expense::create([
                'user_id' => $request->user_id,
                'group_id' => $request->group_id ?? null,
                'description' => $request->description,
                'amount' => $request->amount,
                'expense_date' => $request->expense_date,
                'category' => $request->category,
                'status' => $request->status,
                'notes' => $request->notes ?? null,
            ]);

            // --- SECTION REMOVED ---
            // The logic for deducting from user and group budget_left columns
            // has been removed. The frontend is now responsible for calculating
            // total spending and comparing it to the budget limit.
            // -------------------------

            // ✅ Handle Splits (This logic remains the same)
            if ($request->group_id && $request->splits) {
                $totalAmount = $request->amount;
                $splitsInput = $request->splits;
                $method = $request->method;
                $userId = $request->user_id;
                $splits = [];
                $owedAmounts = [];
                $paidByLent = 0;

                switch ($method) {
                    case 'equal':
                        // Note: Flutter sends splits as {'user_id': true}. We count the keys.
                        $selectedMembers = array_keys($splitsInput);
                        $numUsers = count($selectedMembers);
                        if ($numUsers === 0) {
                             throw new \Exception("At least one member must be selected for an equal split.");
                        }
                        $perUser = round($totalAmount / $numUsers, 2);

                        foreach ($selectedMembers as $uid) {
                            if ($uid != $userId) $owedAmounts[$uid] = $perUser;
                        }
                        // The amount the payer is responsible for is what's left.
                        $paidByLent = $totalAmount - array_sum($owedAmounts);
                        break;

                    case 'unequal':
                        if (array_sum($splitsInput) != $totalAmount) {
                            throw new \Exception("Unequal split sum must equal total amount");
                        }
                        foreach ($splitsInput as $uid => $val) {
                            if ($uid != $userId) $owedAmounts[$uid] = $val;
                        }
                        $paidByLent = $totalAmount - array_sum($owedAmounts);
                        break;

                    // ... other split methods can remain if you plan to use them ...
                }

                // Insert paid by user
                $splits[] = [
                    'expense_id' => $expense->id,
                    'user_id' => $userId,
                    'amount' => $paidByLent,
                    'type' => 'lent',
                    'method' => $method,
                    'value' => null, // Simplified for now
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Insert owed by others
                foreach ($owedAmounts as $uid => $amount) {
                    $splits[] = [
                        'expense_id' => $expense->id,
                        'user_id' => $uid,
                        'amount' => $amount,
                        'type' => 'owed',
                        'method' => $method,
                        'value' => $amount, // The value owed is the amount itself
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                Split::insert($splits);

                // ✅ Update totals (This should remain)
                $userIds = collect($splits)->pluck('user_id')->unique();
                foreach ($userIds as $uid) {
                    if ($u = User::find($uid)) {
                        $u->updateTotals();
                    }
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Expense created successfully!',
                'expense' => $expense
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    // ---------------- DESTROY EXPENSE (UPDATED) ----------------
    public function destroy(Request $request, Expense $expense)
    {
        $user = $request->user();
        $isOwner = $user->id === $expense->user_id;
        $isGroupAdmin = false;
    
        if ($expense->group_id) {
            $group = Group::find($expense->group_id);
            if ($group && $group->created_by === $user->id) {
                $isGroupAdmin = true;
            }
        }
    
        if (!$isOwner && !$isGroupAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You are not the owner of this expense or the group admin.'
            ], 403);
        }
    
        DB::beginTransaction();
    
        try {
            // --- SECTION REMOVED ---
            // The logic for restoring user and group budget_left columns
            // has been removed as these columns no longer exist.
            // -------------------------
    
            // ✅ Delete the Expense (This will trigger the model event to delete splits)
            $expense->delete();
    
            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'Expense deleted successfully!'
            ], 200);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // ... rest of the controller is unchanged ...
    public function getBudgetLeft($groupId)
    {
        $group = Group::find($groupId);
        if (!$group) {
            return response()->json(['budgetLeft' => 0]);
        }

        $totalSpent = $group->expenses()->sum('amount');
        $budgetLeft = max($group->budget - $totalSpent, 0);

        return response()->json(['budgetLeft' => $budgetLeft]);
    }

    public function checkBudget($groupId, $amount)
    {
        $group = Group::find($groupId);
        if (!$group) {
            return response()->json(['error' => 'Group not found'], 404);
        }

        $totalSpent = $group->expenses()->sum('amount');
        $budget = (float) $group->budget ?? 0;
        $carryForward = (float) $group->carry_forward_balance ?? 0;
        $newTotal = (float) $totalSpent + (float) $amount;

        return response()->json([
            'budget' => $budget,
            'carry_forward' => $carryForward,
            'spent' => (float) $totalSpent,
            'new_total' => $newTotal,
            'exceeded' => $newTotal > ($budget + $carryForward),
        ]);
    }

    public function checkPersonalBudget($amount)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $totalSpent = Expense::where('user_id', $user->id)
            ->whereNull('group_id')
            ->sum('amount');
        
        // Use the new JSON budget field
        $budget = (float) ($user->budget['total'] ?? 0.0);
        $newTotal = $totalSpent + $amount;

        return response()->json([
            'budget' => $budget,
            'spent' => $totalSpent,
            'new_total' => $newTotal,
            'budgetLeft' => max($budget - $newTotal, 0),
            'exceeded' => $newTotal > $budget,
        ]);
    }
}