<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use App\Models\SavingsContribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingsContributionController extends Controller
{
  public function store(Request $request, $goalId)
{
    $data = $request->validate([
        'amount' => 'required|numeric|min:1',
        'date' => 'required|date',
        'note' => 'nullable|string',
    ]);

    $goal = Saving::where('id', $goalId)->where('user_id', Auth::id())->firstOrFail();

    SavingsContribution::create([
        'goal_id' => $goal->id,
        'user_id' => Auth::id(),
        'amount' => $data['amount'],
        'date' => $data['date'],
        'note' => $data['note'] ?? null,
    ]);

    // Update current_amount
    $goal->current_amount += $data['amount'];
    if ($goal->current_amount >= $goal->target_amount) {
        $goal->status = 'completed';
    }
    $goal->save();

    return redirect('/account/savings/'.$goal->id);
}

}

