<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;
use App\Models\SavingsContribution;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class savingsContributionController extends Controller
{
    /**
     * POST /api/savings/{goalId}/contributions
     * Add a contribution to a savings goal
     */
    public function store(Request $request, $goalId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'date'   => 'required|date_format:Y-m-d',
            'note'   => 'nullable|string|max:500',
        ]);

        $goal = Saving::where('id', $goalId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // ✅ Use transaction for data consistency
        DB::beginTransaction();
        try {
            // Create contribution
            $contribution = SavingsContribution::create([
                'goal_id' => $goal->id,
                'user_id' => Auth::id(),
                'amount'  => $request->amount,
                'date'    => $request->date,
                'note'    => $request->note,
            ]);

            // Update current amount in goal
            $goal->current_amount += $request->amount;
            
            // Check if goal is completed
            if ($goal->current_amount >= $goal->target_amount) {
                $goal->status = 'completed';
            }
            
            $goal->save();

            DB::commit();

            // Refresh to get updated data
            $contribution->refresh();
            $goal->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Contribution added successfully',
                'contribution' => $contribution,
                'goal' => $goal
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to add contribution: ' . $e->getMessage()
            ], 500);
        }
    }
}