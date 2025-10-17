<?php

 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Saving;
use App\Models\SavingsContribution;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    // List all incomes of logged-in user
    public function index() {
        $incomes = Income::where('user_id', Auth::id())
            ->orderBy('income_date','desc')
            ->get();
        return view('user.incomes.index', compact('incomes'));
    }

    // Show form to create new income
    public function create() {
        return view('user.incomes.create');
    }

    // Store new income and make contributions to savings goals
    public function store(Request $request) {
        $request->validate([
            'source' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'income_date' => 'required|date',
            'contribution_percentage' => 'required|numeric|min:0|max:100',
        ]);

        // 1️⃣ Create Income
        $income = Income::create([
            'user_id' => Auth::id(),
            'source' => $request->source,
            'amount' => $request->amount,
            'income_date' => $request->income_date,
            'notes' => $request->notes
        ]);

        // 2️⃣ Automatic contribution to active savings goals
        $userGoals = Saving::where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        $contributionPercentage = $request->contribution_percentage / 100; // convert to decimal

        foreach ($userGoals as $goal) {
            $contributionAmount = $income->amount * $contributionPercentage;

            // Update current_amount in goal
            $goal->current_amount += $contributionAmount;
            $goal->save();

            // Save contribution entry in pivot table
            SavingsContribution::create([
                'goal_id' => $goal->id,
                'user_id' => Auth::id(),
                'amount' => $contributionAmount,
                'date' => $income->income_date,
                'note' => 'Auto contribution from income #' . $income->id
            ]);
        }

        return redirect()->route('incomes.index')
            ->with('success', 'Income added and contribution made to savings goals.');
    }

    // Show form to edit existing income
    public function edit(Income $income) {
        return view('user.incomes.edit', compact('income'));
    }

    // Update existing income
    public function update(Request $request, Income $income) {
        $request->validate([
            'source' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'income_date' => 'required|date'
        ]);

        $income->update($request->only(['source','amount','income_date','notes']));

        return redirect()->route('incomes.index')
            ->with('success', 'Income updated successfully');
    }

    // Delete income
    public function destroy(Income $income) {
        $income->delete();
        return redirect()->route('incomes.index')
            ->with('success', 'Income deleted successfully');
    }
}
