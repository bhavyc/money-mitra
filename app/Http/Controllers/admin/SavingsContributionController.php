<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Saving;
use App\Models\SavingsContribution;
use Illuminate\Http\Request;

class  SavingsContributionController extends Controller
{
    public function store(Request $request, $goalId)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'date'   => 'required|date',
            'note'   => 'nullable|string',
        ]);

        // Admin ko user check karne ki zarurat nahi, direct goal le lo
        $goal = Saving::findOrFail($goalId);

        // Create contribution (admin ke through bhi ho raha hai isliye user_id goal ka user hoga)
        SavingsContribution::create([
            'goal_id' => $goal->id,
            'user_id' => $goal->user_id, // ✅ goal ke owner ka user_id
            'amount'  => $data['amount'],
            'date'    => $data['date'],
            'note'    => $data['note'] ?? null,
        ]);

        // Update current_amount + status
        $goal->current_amount += $data['amount'];
        if ($goal->current_amount >= $goal->target_amount) {
            $goal->status = 'completed';
        }
        $goal->save();

        return redirect()->route('admin.savings.show', $goal->id)
                         ->with('success', 'Contribution added successfully.');
    }
}
