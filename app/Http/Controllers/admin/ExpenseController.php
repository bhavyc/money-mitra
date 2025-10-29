<?php





// <?php

// namespace App\Http\Controllers\Admin;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use App\Models\Expense;
// use App\Models\User;
// use App\Models\Group;
// use App\Models\Split;
// use Illuminate\Support\Facades\DB;

// class ExpenseController extends Controller
// {
//     // ---------------- LIST ----------------
//     function index()
//     {
//         $expenses = Expense::with(['user', 'group', 'splits.user'])->paginate(10);
//         return view('admin.expenses.index', compact('expenses'));
//     }

//     // ---------------- CREATE FORM ----------------
//     function create()
//     {
//         $users = User::where('role', '!=', 'admin')->get();
//         $groups = Group::all();
//         return view('admin.expenses.create', compact('users', 'groups'));
//     }

//     // ---------------- STORE NEW EXPENSE ----------------
//     public function store(Request $request)
//     {
//         $rules = [
//             'user_id' => 'required|exists:users,id',
//             'group_id' => 'nullable|exists:groups,id',
//             'description' => 'required|string|max:255',
//             'amount' => 'required|numeric|min:1',
//             'expense_date' => 'required|date',
//             'category' => 'required|string|max:100',
//             'status' => 'required|in:pending,approved,rejected',
//         ];

//         if ($request->group_id) {
//             $rules['method'] = 'required|in:equal,unequal,percentage,shares,adjustment';
//             $rules['splits'] = 'required|array';
//         }

//         $request->validate($rules);

//         DB::beginTransaction();

//         try {
//             $expense = Expense::create([
//                 'user_id' => $request->user_id,
//                 'group_id' => $request->group_id ?? null,
//                 'description' => $request->description,
//                 'amount' => $request->amount,
//                 'expense_date' => $request->expense_date,
//                 'category' => $request->category,
//                 'status' => $request->status,
//                 'notes' => $request->notes ?? null,
//             ]);

//             // ✅ Deduct from Group budget_left
//             if ($request->group_id) {
//                 $group = Group::find($request->group_id);
//                 if ($group) {
//                     if ($group->budget_left < $request->amount) {
//                         throw new \Exception("Group budget not sufficient");
//                     }
//                     $group->budget_left -= $request->amount;
//                     $group->save();
//                 }
//             }

//             // ✅ Deduct from User budget_left
//             $user = User::find($request->user_id);
//             if ($user) {
//                 if ($user->budget_left < $request->amount) {
//                     throw new \Exception("Personal budget not sufficient");
//                 }
//                 $user->budget_left -= $request->amount;
//                 $user->save();
//             }

//             // ✅ Handle splits
//             if ($request->group_id && $request->splits) {
//                 $totalAmount = $request->amount;
//                 $splitsInput = $request->splits;
//                 $method = $request->method;
//                 $splits = [];

//                 if ($method === 'equal') {
//                     $perUserAmount = round($totalAmount / count($splitsInput), 2);
//                     foreach ($splitsInput as $user_id => $val) {
//                         $splits[] = [
//                             'expense_id' => $expense->id,
//                             'user_id' => $user_id,
//                             'amount' => $perUserAmount,
//                             'type' => $user_id == $request->user_id ? 'lent' : 'owed',
//                             'method' => $method,
//                             'value' => $perUserAmount,
//                             'created_at' => now(),
//                             'updated_at' => now(),
//                         ];
//                     }
//                 } elseif ($method === 'unequal') {
//                     $sum = array_sum($splitsInput);
//                     if ($sum != $totalAmount) {
//                         throw new \Exception("Unequal split sum must equal total amount");
//                     }
//                     foreach ($splitsInput as $user_id => $amount) {
//                         $splits[] = [
//                             'expense_id' => $expense->id,
//                             'user_id' => $user_id,
//                             'amount' => $amount,
//                             'type' => $user_id == $request->user_id ? 'lent' : 'owed',
//                             'method' => $method,
//                             'value' => $amount,
//                             'created_at' => now(),
//                             'updated_at' => now(),
//                         ];
//                     }
//                 } elseif ($method === 'percentage') {
//                     foreach ($splitsInput as $user_id => $percentage) {
//                         $amount = round($totalAmount * ($percentage / 100), 2);
//                         $splits[] = [
//                             'expense_id' => $expense->id,
//                             'user_id' => $user_id,
//                             'amount' => $amount,
//                             'type' => $user_id == $request->user_id ? 'lent' : 'owed',
//                             'method' => $method,
//                             'value' => $percentage,
//                             'created_at' => now(),
//                             'updated_at' => now(),
//                         ];
//                     }
//                 } elseif ($method === 'shares') {
//                     $totalShares = array_sum($splitsInput);
//                     foreach ($splitsInput as $user_id => $share) {
//                         $amount = round($totalAmount * ($share / $totalShares), 2);
//                         $splits[] = [
//                             'expense_id' => $expense->id,
//                             'user_id' => $user_id,
//                             'amount' => $amount,
//                             'type' => $user_id == $request->user_id ? 'lent' : 'owed',
//                             'method' => $method,
//                             'value' => $share,
//                             'created_at' => now(),
//                             'updated_at' => now(),
//                         ];
//                     }
//                 } elseif ($method === 'adjustment') {
//                     $sum = array_sum($splitsInput);
//                     if ($sum != $totalAmount) {
//                         throw new \Exception("Adjusted split sum must equal total amount");
//                     }
//                     foreach ($splitsInput as $user_id => $amount) {
//                         $splits[] = [
//                             'expense_id' => $expense->id,
//                             'user_id' => $user_id,
//                             'amount' => $amount,
//                             'type' => $user_id == $request->user_id ? 'lent' : 'owed',
//                             'method' => $method,
//                             'value' => $amount,
//                             'created_at' => now(),
//                             'updated_at' => now(),
//                         ];
//                     }
//                 }

//                 Split::insert($splits);

//                 // ✅ Update totals via helper
//                 $userIds = collect($splits)->pluck('user_id')->unique();
//                 foreach ($userIds as $uid) {
//                     if ($u = User::find($uid)) {
//                         $u->updateTotals();
//                     }
//                 }
//             }

//             // ✅ Update group carry forward
//             if ($request->group_id) {
//                 $group = Group::find($request->group_id);
//                 if ($group) {
//                     $totalExpenses = $group->expenses()->where('status', '!=', 'rejected')->sum('amount');
//                     $carryForward = $totalExpenses - $group->budget;
//                     $group->carry_forward_balance = $carryForward > 0 ? $carryForward : 0;
//                     $group->save();
//                 }
//             }

//             DB::commit();
//             return redirect()->route('admin.expenses.index')->with('success', 'Expense created successfully!');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
//         }
//     }

//     // ---------------- EDIT FORM ----------------
//     function edit($id)
//     {
//         $expense = Expense::findOrFail($id);
//         $users = User::where('role', '!=', 'admin')->get();
//         $groups = Group::all();
//         return view('admin.expenses.edit', compact('expense', 'users', 'groups'));
//     }

//     // ---------------- UPDATE EXPENSE ----------------
//     function update(Request $request, $id)
//     {
//         $request->validate([
//             'user_id' => 'required|exists:users,id',
//             'group_id' => 'nullable|exists:groups,id',
//             'description' => 'required|string|max:255',
//             'amount' => 'required|numeric|min:0',
//             'expense_date' => 'required|date',
//             'category' => 'nullable|string|max:100',
//             'status' => 'in:pending,approved,rejected',
//             'notes' => 'nullable|string|max:500',
//         ]);

//         $expense = Expense::findOrFail($id);
//         $expense->update($request->all());

//         // ✅ Recalculate group carry forward
//         if ($expense->group_id) {
//             $group = Group::find($expense->group_id);
//             if ($group) {
//                 $totalExpenses = $group->expenses()->where('status', '!=', 'rejected')->sum('amount');
//                 $carryForward = $totalExpenses - $group->budget;
//                 $group->carry_forward_balance = $carryForward > 0 ? $carryForward : 0;
//                 $group->save();
//             }
//         }

//         return redirect()->route('admin.expenses.index')->with('success', 'Expense updated successfully.');
//     }

//     // ---------------- DELETE EXPENSE ----------------
//     function destroy($id)
//     {
//         $expense = Expense::with('splits.user', 'group')->findOrFail($id);

//         $userIds = $expense->splits->pluck('user_id')->unique();

//         $expense->splits()->delete();
//         $group = $expense->group;
//         $expense->delete();

//         // ✅ Recalculate totals for all users involved
//         foreach ($userIds as $uid) {
//             if ($u = User::find($uid)) {
//                 $u->updateTotals();
//             }
//         }

//         // ✅ Recalculate group carry forward
//         if ($group) {
//             $totalExpenses = $group->expenses()->where('status', '!=', 'rejected')->sum('amount');
//             $carryForward = $totalExpenses - $group->budget;
//             $group->carry_forward_balance = $carryForward > 0 ? $carryForward : 0;
//             $group->save();
//         }

//         return redirect()->route('admin.expenses.index')->with('success', 'Expense deleted successfully.');
//     }

//     // ---------------- AJAX: GET USERS BY GROUP ----------------
//     public function getUsersByGroup($id)
//     {
//         $group = Group::with('users')->findOrFail($id);
//         return response()->json($group->users);
//     }

//     // ---------------- AJAX: GET GROUPS BY USER ----------------
//     public function getGroupsByUser($id)
//     {
//         $user = User::with('groups.expenses')->findOrFail($id);

//         $groups = $user->groups->map(function ($group) {
//             $spent = $group->expenses()->where('status', '!=', 'rejected')->sum('amount');
//             return [
//                 'id' => $group->id,
//                 'name' => $group->name,
//                 'budget' => $group->budget,
//                 'budget_left' => $group->budget - $spent,
//             ];
//         });

//         return response()->json($groups);
//     }
// }

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\User;
use App\Models\Group;
use App\Models\Split;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    // ---------------- LIST ----------------
    function index()
    {
        $expenses = Expense::with(['user', 'group', 'splits.user'])->paginate(10);
        return view('admin.expenses.index', compact('expenses'));
    }

    // ---------------- CREATE FORM ----------------
    function create()
    {
        $users = User::where('role', '!=', 'admin')->get();
        $groups = Group::all();
        return view('admin.expenses.create', compact('users', 'groups'));
    }

    // ---------------- STORE NEW EXPENSE ----------------
public function store(Request $request)
{
    // ✅ Validation
    $rules = [
        'user_id' => 'required|exists:users,id',
        'group_id' => 'nullable|exists:groups,id',
        'description' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0.01',
        'expense_date' => 'required|date',
        'category' => 'required|string|max:100',
        'status' => 'required|in:pending,approved,rejected',
    ];

    if ($request->group_id) {
        $rules['method'] = 'required|in:equal,unequal,percentage,shares,adjustment';
        $rules['splits'] = 'required|array';
        $rules['splits.*'] = 'numeric|min:0';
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

        // ✅ Deduct from Group budget_left
        if ($request->group_id) {
            $group = Group::find($request->group_id);
            if ($group && $group->budget_left < $request->amount) {
                throw new \Exception("Group budget not sufficient");
            }
            if ($group) {
                $group->budget_left -= $request->amount;
                $group->save();
            }
        }

        // ✅ Deduct from User budget_left
        // $user = User::find($request->user_id);
        // if ($user && $user->budget_left < $request->amount) {
        //     throw new \Exception("Personal budget not sufficient");
        // }
        // if ($user) {
        //     $user->budget_left -= $request->amount;
        //     $user->save();
        // }

        // ✅ Handle Splits if group exists
        if ($request->group_id && !empty($request->splits)) {
            $splitsInput = $request->splits;
            $method = $request->method;
            $payerId = $request->user_id;
            $splits = [];
            $owedAmounts = [];
            $paidByPayer = 0;

            switch ($method) {
                case 'equal':
                    $numUsers = count($splitsInput);
                    $perUser = round($request->amount / $numUsers, 2);
                    foreach ($splitsInput as $uid => $val) {
                        if ($uid != $payerId) $owedAmounts[$uid] = $perUser;
                    }
                    $paidByPayer = $request->amount - array_sum($owedAmounts);
                    break;

                case 'unequal':
                case 'adjustment':
                    if (round(array_sum($splitsInput),2) != round($request->amount,2)) {
                        throw new \Exception("Split sum must equal total amount");
                    }
                    foreach ($splitsInput as $uid => $val) {
                        if ($uid != $payerId) $owedAmounts[$uid] = $val;
                    }
                    $paidByPayer = $request->amount - array_sum($owedAmounts);
                    break;

                case 'percentage':
                    $totalPercent = array_sum($splitsInput);
                    if (round($totalPercent,2) != 100) {
                        throw new \Exception("Percentages must sum to 100");
                    }
                    foreach ($splitsInput as $uid => $perc) {
                        if ($uid != $payerId) $owedAmounts[$uid] = round($request->amount * ($perc/100),2);
                    }
                    $paidByPayer = $request->amount - array_sum($owedAmounts);
                    break;

                case 'shares':
                    $totalShares = array_sum($splitsInput);
                    foreach ($splitsInput as $uid => $share) {
                        if ($uid != $payerId) $owedAmounts[$uid] = round($request->amount * ($share/$totalShares),2);
                    }
                    $paidByPayer = $request->amount - array_sum($owedAmounts);
                    break;
            }

            // ✅ Insert payer split
            $splits[] = [
                'expense_id' => $expense->id,
                'user_id' => $payerId,
                'amount' => $paidByPayer,
                'type' => 'lent',
                'method' => $method,
                'value' => $method === 'percentage' ? $splitsInput[$payerId] ?? null : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // ✅ Insert owed splits
            foreach ($owedAmounts as $uid => $amount) {
                $splits[] = [
                    'expense_id' => $expense->id,
                    'user_id' => $uid,
                    'amount' => $amount,
                    'type' => 'owed',
                    'method' => $method,
                    'value' => $method === 'percentage' ? $splitsInput[$uid] : $splitsInput[$uid] ?? $amount,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            Split::insert($splits);
        }

        // ✅ Update Group carry forward
        if ($request->group_id) {
            $group = Group::find($request->group_id);
            if ($group) {
                $totalExpenses = $group->expenses()->where('status','!=','rejected')->sum('amount');
                $carryForward = $totalExpenses - $group->budget;
                $group->carry_forward_balance = $carryForward > 0 ? $carryForward : 0;
                $group->save();
            }
        }

        DB::commit();
        return redirect()->route('admin.expenses.index')->with('success','Expense created successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
    }
}

    // ---------------- EDIT FORM ----------------
    function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $users = User::where('role', '!=', 'admin')->get();
        $groups = Group::all();
        return view('admin.expenses.edit', compact('expense', 'users', 'groups'));
    }

    // ---------------- UPDATE EXPENSE ----------------
    function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'group_id' => 'nullable|exists:groups,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'category' => 'nullable|string|max:100',
            'status' => 'in:pending,approved,rejected',
            'notes' => 'nullable|string|max:500',
        ]);

        $expense = Expense::findOrFail($id);
        $expense->update($request->all());

        // ✅ Recalculate group carry forward
        if ($expense->group_id) {
            $group = Group::find($expense->group_id);
            if ($group) {
                $totalExpenses = $group->expenses()->where('status', '!=', 'rejected')->sum('amount');
                $carryForward = $totalExpenses - $group->budget;
                $group->carry_forward_balance = $carryForward > 0 ? $carryForward : 0;
                $group->save();
            }
        }

        return redirect()->route('admin.expenses.index')->with('success', 'Expense updated successfully.');
    }

    // ---------------- DELETE EXPENSE ----------------
    // function destroy($id)
    // {
    //     $expense = Expense::with('splits.user', 'group')->findOrFail($id);

    //     $userIds = $expense->splits->pluck('user_id')->unique();

    //     $expense->splits()->delete();
    //     $group = $expense->group;
    //     $expense->delete();

    //     // ✅ Recalculate totals for all users involved
    //     foreach ($userIds as $uid) {
    //         if ($u = User::find($uid)) {
    //             $u->updateTotals();
    //         }
    //     }

    //     // ✅ Recalculate group carry forward
    //     if ($group) {
    //         $totalExpenses = $group->expenses()->where('status', '!=', 'rejected')->sum('amount');
    //         $carryForward = $totalExpenses - $group->budget;
    //         $group->carry_forward_balance = $carryForward > 0 ? $carryForward : 0;
    //         $group->save();
    //     }

    //     return redirect()->route('admin.expenses.index')->with('success', 'Expense deleted successfully.');
    // }
  public function destroy(Expense $expense)
    {
        DB::beginTransaction();
        try {
            $involvedUserIds = $expense->splits()->pluck('user_id')->unique();
            $expense->delete(); // Model event apne aap splits delete kar dega

            // Sabhi users ka total update karo
            foreach ($involvedUserIds as $userId) {
                if ($user = User::find($userId)) {
                    $user->updateTotals();
                }
            }
            DB::commit();
            return redirect()->route('admin.expenses.index')->with('success', 'Expense deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    // ---------------- AJAX: GET USERS BY GROUP ----------------
    public function getUsersByGroup($id)
    {
        $group = Group::with('users')->findOrFail($id);
        return response()->json($group->users);
    }

    // ---------------- AJAX: GET GROUPS BY USER ----------------
    public function getGroupsByUser($id)
    {
        $user = User::with('groups.expenses')->findOrFail($id);

        $groups = $user->groups->map(function ($group) {
            $spent = $group->expenses()->where('status', '!=', 'rejected')->sum('amount');
            return [
                'id' => $group->id,
                'name' => $group->name,
                'budget' => $group->budget,
                'budget_left' => $group->budget - $spent,
            ];
        });

        return response()->json($groups);
    }

 public function show($expenseId) // Change type-hint to a simple variable
{
    // Manually find the expense, or fail with a 404 error.
    $expense = Expense::findOrFail($expenseId);

    // Now, let's see what we found
    dd($expense);

    // The rest of your code...
    $expense->load(['user', 'group', 'splits.user']);
    return view('admin.expenses.show', compact('expense'));
}
}
