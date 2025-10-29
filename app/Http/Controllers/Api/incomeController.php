<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Saving;
use App\Models\SavingsContribution;
use Illuminate\Support\Facades\Auth;

class incomeController extends Controller
{
     /**
     * GET /api/incomes
     * List all incomes of authenticated user
     */
    public function index()
    {
        $incomes = Income::where('user_id', Auth::id())
            ->orderBy('income_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'incomes' => $incomes,
        ]);
    }
 
    /**
     * POST /api/incomes
     * Store new income and make contributions to savings goals
     */
    public function store(Request $request)
    {
        $request->validate([
            'source'                 => 'required|string|max:255',
            'amount'                 => 'required|numeric|min:0',
            'income_date'            => 'required|date',
            'contribution_percentage'=> 'required|numeric|min:0|max:100',
            'loan_id'                => 'nullable|exists:loans,id',
        ]);

        // 1️⃣ Create Income
        $income = Income::create([
            'user_id'     => Auth::id(),
            'source'      => $request->source,
            'amount'      => $request->amount,
            'income_date' => $request->income_date,
            'notes'       => $request->notes,
            'loan_id'     => $request->loan_id,
        ]);

        // 2️⃣ Automatic contribution to active savings goals
        $userGoals = Saving::where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        $contributionPercentage = $request->contribution_percentage / 100;

        foreach ($userGoals as $goal) {
            $contributionAmount = $income->amount * $contributionPercentage;

            // Update goal balance
            $goal->current_amount += $contributionAmount;
            $goal->save();

            // Save contribution log
            SavingsContribution::create([
                'goal_id' => $goal->id,
                'user_id' => Auth::id(),
                'amount'  => $contributionAmount,
                'date'    => $income->income_date,
                'note'    => 'Auto contribution from income #' . $income->id
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Income added and contributions made to savings goals',
            'income'  => $income
        ]);
    }

    /**
     * PUT /api/incomes/{id}
     * Update existing income
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'source'      => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0',
            'income_date' => 'required|date',
        ]);

        $income = Income::where('user_id', Auth::id())->findOrFail($id);
        $income->update($request->only(['source','amount','income_date','notes']));

        return response()->json([
            'success' => true,
            'message' => 'Income updated successfully',
            'income'  => $income
        ]);
    }

    /**
     * DELETE /api/incomes/{id}
     * Delete income
     */
    public function destroy($id)
    {
        $income = Income::where('user_id', Auth::id())->findOrFail($id);
        $income->delete();

        return response()->json([
            'success' => true,
            'message' => 'Income deleted successfully'
        ]);
    }
}
