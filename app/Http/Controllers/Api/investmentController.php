<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Investment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule; // <-- ADD THIS LINE

class investmentController extends Controller
{
    /**
     * Display a listing of the user's investments.
     */
    public function index()
    {
        $investments = Investment::where('user_id', Auth::id())
            ->orderBy('investment_date','desc')
            ->get();

        // --- CHANGE HERE ---
        return response()->json([
            'success' => true,
            'investments' => $investments
        ]);
        // --- END CHANGE ---
    }

    /**
     * Store a newly created investment.
     */
    public function store(Request $request)
    {
        // --- CHANGE HERE for stricter validation and date format ---
        $validated = $request->validate([
            'investment_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'investment_date' => 'required|date_format:Y-m-d', // Enforce Y-m-d format
            'type' => ['required', Rule::in(['stocks', 'mutual fund', 'fixed deposit', 'others'])],
            'current_value' => 'required|numeric|min:0', // Make this required for new investments
            'notes' => 'nullable|string'
        ]);

        $investment = Investment::create(array_merge($validated, [
            'user_id' => Auth::id()
        ]));
        // --- END CHANGE ---

        // --- CHANGE HERE for response format ---
        return response()->json([
            'success' => true,
            'message' => 'Investment created successfully',
            'investment' => $investment
        ], 201);
        // --- END CHANGE ---
    }

    /**
     * Show a single investment.
     */
    public function show(Investment $investment)
    {
        if ($investment->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // --- CHANGE HERE for response format ---
        return response()->json([
            'success' => true,
            'investment' => $investment
        ]);
        // --- END CHANGE ---
    }

    /**
     * Update an existing investment.
     */
    public function update(Request $request, Investment $investment)
    {
        if ($investment->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // --- CHANGE HERE for more flexible validation ---
        $validated = $request->validate([
            'investment_name' => 'sometimes|required|string|max:255',
            'amount' => 'sometimes|required|numeric|min:0',
            'investment_date' => 'sometimes|required|date_format:Y-m-d',
            'type' => ['sometimes', 'required', Rule::in(['stocks', 'mutual fund', 'fixed deposit', 'others'])],
            'current_value' => 'sometimes|required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $investment->update($validated);
        // --- END CHANGE ---

        // --- CHANGE HERE for response format ---
        return response()->json([
            'status' => true,
            'message' => 'Investment updated successfully',
            'investment' => $investment->fresh() // Use fresh() to get the updated model
        ]);
        // --- END CHANGE ---
    }

    /**
     * Delete an investment.
     */
    public function destroy(Investment $investment)
    {
        if ($investment->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $investment->delete();

        // --- CHANGE HERE for response format and status code ---
        return response()->json([
            'success' => true,
            'message' => 'Investment deleted successfully'
        ], 200);
        // --- END CHANGE ---
    }
}