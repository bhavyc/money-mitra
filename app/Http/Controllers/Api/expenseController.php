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

        // 1. Fetch personal expenses (where user is the payer and there's no group)
        $personalExpenses = Expense::where('user_id', $user->id)
            ->whereNull('group_id')
            ->latest()
            ->get();

        // 2. Fetch group expenses for all groups the user is a member of
        $groupIds = $user->groups()->pluck('groups.id');
        
        $groupExpenses = Expense::whereIn('group_id', $groupIds)
            // ✅ Eager-load the 'splits' relationship, and for each split, load the 'user'.
            //    Only select the 'id' and 'name' from the user model for efficiency.
            //    Also load the main 'user' (the payer) of the expense.
            ->with(['splits.user:id,name', 'user:id,name']) 
            ->latest()
            ->get();

        // 3. Merge the two collections and sort by creation date to get a unified, chronological list
        $allExpenses = $personalExpenses->merge($groupExpenses)->sortByDesc('created_at')->values();

        return response()->json([
            'success' => true,
            'expenses' => $allExpenses
        ]);
    }

    /**
     * GET /api/expenses/create
     * Get data needed to create an expense (e.g., user's groups).
     */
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

    /**
     * ✅ REFINED: POST /api/expenses
     * Store a new expense and its splits. The logic is mostly the same but with
     * improved robustness and a more helpful response.
     */
    public function store(Request $request)
    {
        $rules = [
            'user_id' => 'required|exists:users,id',
            'group_id' => 'nullable|exists:groups,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'category' => 'required|string|max:100',
            'status' => 'required|in:pending,approved,rejected',
            'loan_id' => 'nullable|exists:loans,id',
        ];

        if ($request->group_id) {
            $rules['method'] = 'required|in:equal,unequal,percentage,shares,adjustment';
            $rules['splits'] = 'required|array';
        }

        $request->validate($rules);

        DB::beginTransaction();

        try {
            // Create the main expense record
            $expense = Expense::create([
                'user_id' => $request->user_id,
                'group_id' => $request->group_id ?? null,
                'description' => $request->description,
                'amount' => $request->amount,
                'expense_date' => $request->expense_date,
                'category' => $request->category,
                'status' => $request->status,
                'notes' => $request->notes ?? null,
                'loan_id' => $request->loan_id ?? null,
            ]);

            // Handle splits if it's a group expense
            if ($request->group_id && $request->splits) {
                $totalAmount = (float) $request->amount;
                $splitsInput = $request->splits;
                $method = $request->method;
                $payerId = $request->user_id; // The person who paid
                $splitsToInsert = [];
                $owedAmounts = [];

                switch ($method) {
                    case 'equal':
                        $selectedMembersIds = array_keys($splitsInput);
                        $numUsers = count($selectedMembersIds);
                        if ($numUsers === 0) {
                             throw new \Exception("At least one member must be selected for an equal split.");
                        }
                        $perUserAmount = round($totalAmount / $numUsers, 2);
                        $totalOwed = 0;

                        // Calculate what everyone else owes
                        foreach ($selectedMembersIds as $uid) {
                            if ($uid != $payerId) {
                                $owedAmounts[$uid] = $perUserAmount;
                                $totalOwed += $perUserAmount;
                            }
                        }
                        // The payer's share is the remaining amount to avoid rounding errors
                        $payerShare = $totalAmount - $totalOwed;
                        break;

                    case 'unequal':
                        // ✅ Use a small tolerance for floating point comparisons
                        if (abs(array_sum($splitsInput) - $totalAmount) > 0.01) {
                            throw new \Exception("The sum of unequal splits must equal the total amount.");
                        }
                        foreach ($splitsInput as $uid => $val) {
                             if ($uid != $payerId) $owedAmounts[$uid] = (float) $val;
                        }
                        $payerShare = (float) ($splitsInput[$payerId] ?? $totalAmount - array_sum($owedAmounts));
                        break;
                    
                    // You can add cases for 'percentage' and 'shares' here if needed
                }

                // Record the payer's share (what they effectively spent)
                $splitsToInsert[] = [
                    'expense_id' => $expense->id,
                    'user_id' => $payerId,
                    'amount' => $payerShare,
                    'type' => 'lent', // 'lent' here signifies the portion they paid for themselves
                    'method' => $method,
                    'created_at' => now(), 'updated_at' => now(),
                ];

                // Record what other members owe
                foreach ($owedAmounts as $uid => $amount) {
                    $splitsToInsert[] = [
                        'expense_id' => $expense->id,
                        'user_id' => $uid,
                        'amount' => $amount,
                        'type' => 'owed',
                        'method' => $method,
                        'created_at' => now(), 'updated_at' => now(),
                    ];
                }

                Split::insert($splitsToInsert);

                // This part for updating user totals can be handled by an observer/event for cleaner code, but this works.
                $allSplitUserIds = collect($splitsToInsert)->pluck('user_id')->unique();
                foreach ($allSplitUserIds as $uid) {
                    if ($u = User::find($uid)) {
                        $u->updateTotals();
                    }
                }
            }

            DB::commit();
            
            // ✅ Return the newly created expense with its splits pre-loaded.
            //    This allows the Flutter app to update its state instantly without a separate API call.
            $expense->load(['splits.user:id,name', 'user:id,name']);

            return response()->json([
                'success' => true,
                'message' => 'Expense created successfully!',
                'expense' => $expense
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 422); // 422 Unprocessable Entity is a good status for validation/logic errors
        }
    }

    /**
     * DELETE /api/expenses/{expense}
     * Deletes an expense and its related splits.
     */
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
            // Note: The logic to update user totals upon deletion should be in the Expense model's 'deleting' event.
            // This keeps the controller clean. Your provided Expense model has this, which is great.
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


    // -------------------------------------------------------------------
    // HELPER METHODS (UNCHANGED)
    // -------------------------------------------------------------------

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
        
        $budgetData = $user->budget; // budget is a JSON column
        $budget = (float) ($budgetData['total'] ?? 0.0);
        $newTotal = $totalSpent + (float)$amount;

        return response()->json([
            'budget' => $budget,
            'spent' => $totalSpent,
            'new_total' => $newTotal,
            'budgetLeft' => max($budget - $newTotal, 0),
            'exceeded' => $newTotal > $budget,
        ]);
    }
}