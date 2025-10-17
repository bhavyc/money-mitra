<?php
// File: app/Http/Controllers/api/savingsController.php

namespace App\Http\Controllers\api;

use App\Models\Saving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class savingsController extends Controller
{
    // List all goals for logged-in user
    public function index()
    {
        $savings = Saving::where('user_id', Auth::id())
            ->with('contributions')
            ->get();
        
        return response()->json([
            'success' => true,
            'savings' => $savings,
        ], 200);
    }

    // Create a new savings goal
    public function store(Request $request)
    {
        $data = $request->validate([
            'goal_name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'target_month' => 'required|date_format:Y-m',
        ]);

        $saving = Saving::create([
            'user_id' => Auth::id(),
            'goal_name' => $data['goal_name'],
            'target_amount' => $data['target_amount'],
            'target_month' => $data['target_month'],
            'current_amount' => 0,
            'status' => 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Savings goal created successfully',
            'saving' => $saving,
        ], 201);
    }

    // Get a specific savings goal with contributions
    public function show($id)
    {
        $goal = Saving::with('contributions')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'saving' => $goal,
        ], 200);
    }

    // Update a savings goal
    public function update(Request $request, $id)
    {
        $goal = Saving::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $data = $request->validate([
            'goal_name' => 'sometimes|string|max:255',
            'target_amount' => 'sometimes|numeric|min:1',
            'target_month' => 'sometimes|date_format:Y-m',
        ]);

        $goal->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Savings goal updated successfully',
            'saving' => $goal,
        ], 200);
    }

    // DELETE: Remove a savings goal
    public function destroy($id)
    {
        $goal = Saving::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Delete all associated contributions first
        $goal->contributions()->delete();
        
        // Delete the goal
        $goal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Savings goal deleted successfully',
        ], 200);
    }
}
?>