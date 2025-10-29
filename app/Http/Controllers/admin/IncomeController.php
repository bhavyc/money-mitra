<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Saving;
use App\Models\SavingsContribution;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class IncomeController extends Controller
{
     // List all incomes for admin
    // public function index() {
    //     $incomes = Income::with('user') // eager load user
    //         ->orderBy('income_date', 'desc')
    //         ->get();
    //     return view('admin.incomes.index', compact('incomes'));
    // }

    // // Show form to create income for any user
    // public function create() {
    //     $users = User::all(); // admin can select user
    //     return view('admin.incomes.create', compact('users'));
    // }

    // // Store income for any user
    // public function store(Request $request) {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'source' => 'required|string|max:255',
    //         'amount' => 'required|numeric|min:0',
    //         'income_date' => 'required|date',
    //         'contribution_percentage' => 'required|numeric|min:0|max:100',
    //     ]);

    //     // 1️⃣ Create Income
    //     $income = Income::create([
    //         'user_id' => $request->user_id,
    //         'source' => $request->source,
    //         'amount' => $request->amount,
    //         'income_date' => $request->income_date,
    //         'notes' => $request->notes
    //     ]);

    //     // 2️⃣ Automatic contribution to active savings goals of that user
    //     $userGoals = Saving::where('user_id', $request->user_id)
    //         ->where('status', 'active')
    //         ->get();

    //     $contributionPercentage = $request->contribution_percentage / 100;

    //     foreach ($userGoals as $goal) {
    //         $contributionAmount = $income->amount * $contributionPercentage;

    //         $goal->current_amount += $contributionAmount;
    //         $goal->save();

    //         SavingsContribution::create([
    //             'goal_id' => $goal->id,
    //             'user_id' => $request->user_id,
    //             'amount' => $contributionAmount,
    //             'date' => $income->income_date,
    //             'note' => 'Auto contribution from income #' . $income->id
    //         ]);
    //     }

    //     return redirect()->route('admin.incomes.index')
    //         ->with('success', 'Income added and contribution made to savings goals.');
    // }

    // // Show form to edit existing income
    // public function edit(Income $income) {
    //     $users = User::all();
    //     return view('admin.incomes.edit', compact('income', 'users'));
    // }

    // // Update income
    // public function update(Request $request, Income $income) {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'source' => 'required|string|max:255',
    //         'amount' => 'required|numeric|min:0',
    //         'income_date' => 'required|date'
    //     ]);

    //     $income->update($request->only(['user_id','source','amount','income_date','notes']));

    //     return redirect()->route('admin.incomes.index')
    //         ->with('success', 'Income updated successfully');
    // }

    // // Delete income
    // public function destroy(Income $income) {
    //     $income->delete();
    //     return redirect()->route('admin.incomes.index')
    //         ->with('success', 'Income deleted successfully');
    // }


     public function index() {
        // 'user' aur 'user' ke 'savings' ko ek saath load karein
        $incomes = Income::with('user.savings')->orderBy('income_date', 'desc')->paginate(15);
        return view('admin.incomes.index', compact('incomes'));
    }

    public function create() {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.incomes.create', compact('users'));
    }

    public function store(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'source' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'income_date' => 'required|date',
            'contribution_percentage' => 'nullable|numeric|min:0|max:100',
        ]);
        
        $income = Income::create($request->all());

        // Auto contribution logic (optional for admin)
        if ($request->filled('contribution_percentage') && $request->contribution_percentage > 0) {
            $userGoals = Saving::where('user_id', $request->user_id)->where('status', 'active')->get();
            $contributionPercentage = $request->contribution_percentage / 100;
            foreach ($userGoals as $goal) {
                $contributionAmount = $income->amount * $contributionPercentage;
                $goal->current_amount += $contributionAmount;
                $goal->save();
                SavingsContribution::create([
                    'goal_id' => $goal->id,
                    'user_id' => $request->user_id,
                    'amount'  => $contributionAmount,
                    'date'    => $income->income_date,
                    'note'    => 'Auto contribution from income #' . $income->id
                ]);
            }
        }

        return redirect()->route('admin.incomes.index')->with('success', 'Income added successfully.');
    }

    public function edit(Income $income) {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.incomes.edit', compact('income', 'users'));
    }

    public function update(Request $request, Income $income) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'source' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'income_date' => 'required|date'
        ]);

        $income->update($request->all());
        return redirect()->route('admin.incomes.index')->with('success', 'Income updated successfully');
    }

    public function destroy(Income $income) {
        $income->delete();
        return redirect()->route('admin.incomes.index')->with('success', 'Income deleted successfully');
    }

    public function show(Income $income)
{
    // Load related user and the loan if it's associated
    $income->load(['user', 'loan']);
    return view('admin.incomes.show', compact('income'));
}
}
