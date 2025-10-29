<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;
use Illuminate\Support\Facades\Auth;

class savingsController extends Controller
{
    /**
     * GET /api/savings
     * List all savings goals of authenticated user
     */
    // public function index()
    // {
    //     $user = Auth::user();
    //     $savings = Saving::where('user_id', $user->id)->get();

    //     return response()->json([
    //         'success' => true,
    //         'savings' => $savings
    //     ]);
    // }

    // /**
    //  * POST /api/savings
    //  * Create a new savings goal
    //  */
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'goal_name' => 'required|string|max:255',
    //         'target_amount' => 'required|numeric|min:1',
    //         'target_month' => 'required|date_format:Y-m',
    //         // New fields
    //         'category' => 'nullable|string|in:home,vehicle,travel,wedding,education,emergency,entertainment,investment,electronics,other',
    //         'starting_amount' => 'nullable|numeric|min:0',
    //         'contribution_frequency' => 'nullable|string|in:daily,weekly,monthly,quarterly,yearly',
    //         'priority' => 'nullable|string|in:high,medium,low',
    //         'reminder_enabled' => 'nullable|boolean',
    //         'reminder_day' => 'nullable|integer|min:1|max:28',
    //     ]);

    //     $saving = Saving::create([
    //         'user_id' => Auth::id(),
    //         'goal_name' => $validated['goal_name'],
    //         'target_amount' => $validated['target_amount'],
    //         'target_month' => $validated['target_month'],
    //         'current_amount' => $validated['starting_amount'] ?? 0,
    //         'status' => 'active',
    //         // New fields with defaults
    //         'category' => $validated['category'] ?? 'other',
    //         'starting_amount' => $validated['starting_amount'] ?? 0,
    //         'contribution_frequency' => $validated['contribution_frequency'] ?? 'monthly',
    //         'priority' => $validated['priority'] ?? 'medium',
    //         'reminder_enabled' => $validated['reminder_enabled'] ?? false,
    //         'reminder_day' => $validated['reminder_day'] ?? null,
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Savings goal created successfully',
    //         'saving' => $saving
    //     ]);
    // }

    // /**
    //  * GET /api/savings/{id}
    //  * Show details of a specific savings goal with contributions
    //  */
    // public function show($id)
    // {
    //     $saving = Saving::with('contributions')
    //         ->where('id', $id)
    //         ->where('user_id', Auth::id())
    //         ->firstOrFail();

    //     return response()->json([
    //         'success' => true,
    //         'saving' => $saving
    //     ]);
    // }

    // /**
    //  * PUT /api/savings/{saving}
    //  * Update a savings goal
    //  */
    // public function update(Request $request, Saving $saving)
    // {
    //     // Authorization Check
    //     if ($request->user()->id !== $saving->user_id) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthorized. You can only update your own savings goals.'
    //         ], 403);
    //     }
        
    //     // Validation
    //     $validated = $request->validate([
    //         'goal_name' => 'sometimes|required|string|max:255',
    //         'target_amount' => 'sometimes|required|numeric|min:1',
    //         'target_month' => 'sometimes|required|date_format:Y-m',
    //         // New fields (all optional for updates)
    //         'category' => 'sometimes|string|in:home,vehicle,travel,wedding,education,emergency,entertainment,investment,electronics,other',
    //         'starting_amount' => 'sometimes|numeric|min:0',
    //         'contribution_frequency' => 'sometimes|string|in:daily,weekly,monthly,quarterly,yearly',
    //         'priority' => 'sometimes|string|in:high,medium,low',
    //         'reminder_enabled' => 'sometimes|boolean',
    //         'reminder_day' => 'sometimes|integer|min:1|max:28|nullable',
    //     ]);
        
    //     // Update & Save
    //     $saving->update($validated);
        
    //     // Refresh to get updated data
    //     $saving->refresh();
        
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Savings goal updated successfully',
    //         'saving' => $saving
    //     ]);
    // }

    // /**
    //  * DELETE /api/savings/{saving}
    //  * Delete a savings goal
    //  */
    // public function destroy(Saving $saving)
    // {
    //     // Authorization Check
    //     if (request()->user()->id !== $saving->user_id) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthorized. You can only delete your own savings goals.'
    //         ], 403);
    //     }

    //     try {
    //         $saving->delete();
            
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Savings goal deleted successfully'
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to delete savings goal'
    //         ], 500);
    //     }
    // }

       public function index()
    {
        $user = Auth::user();
        $savings = Saving::where('user_id', $user->id)->get();

        return response()->json([
            'success' => true,
            'savings' => $savings
        ]);
    }

    /**
     * POST /api/savings
     * Create a new savings goal
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'goal_name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'target_month' => 'required|date_format:Y-m',
            // New fields
            'category' => 'nullable|string|in:home,vehicle,travel,wedding,education,emergency,entertainment,investment,electronics,other',
            'starting_amount' => 'nullable|numeric|min:0',
            'contribution_frequency' => 'nullable|string|in:daily,weekly,monthly,quarterly,yearly',
            'priority' => 'nullable|string|in:high,medium,low',
            'reminder_enabled' => 'nullable|boolean',
            'reminder_day' => 'nullable|integer|min:1|max:28',
        ]);

        $saving = Saving::create([
            'user_id' => Auth::id(),
            'goal_name' => $validated['goal_name'],
            'target_amount' => $validated['target_amount'],
            'target_month' => $validated['target_month'],
            'current_amount' => $validated['starting_amount'] ?? 0,
            'status' => 'active',
            // New fields with defaults
            'category' => $validated['category'] ?? 'other',
            'starting_amount' => $validated['starting_amount'] ?? 0,
            'contribution_frequency' => $validated['contribution_frequency'] ?? 'monthly',
            'priority' => $validated['priority'] ?? 'medium',
            'reminder_enabled' => $validated['reminder_enabled'] ?? false,
            'reminder_day' => $validated['reminder_day'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Savings goal created successfully',
            'saving' => $saving
        ]);
    }

    /**
     * GET /api/savings/{id}
     * Show details of a specific savings goal with contributions
     */
    public function show($id)
    {
        $saving = Saving::with('contributions')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'saving' => $saving
        ]);
    }

    /**
     * PUT /api/savings/{saving}
     * Update a savings goal
     */
    public function update(Request $request, Saving $saving)
    {
        // Authorization Check
        if ($request->user()->id !== $saving->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You can only update your own savings goals.'
            ], 403);
        }
        
        // Validation
        $validated = $request->validate([
            'goal_name' => 'sometimes|required|string|max:255',
            'target_amount' => 'sometimes|required|numeric|min:1',
            'target_month' => 'sometimes|required|date_format:Y-m',
            // New fields (all optional for updates)
            'category' => 'sometimes|string|in:home,vehicle,travel,wedding,education,emergency,entertainment,investment,electronics,other',
            'starting_amount' => 'sometimes|numeric|min:0',
            'contribution_frequency' => 'sometimes|string|in:daily,weekly,monthly,quarterly,yearly',
            'priority' => 'sometimes|string|in:high,medium,low',
            'reminder_enabled' => 'sometimes|boolean',
            'reminder_day' => 'sometimes|integer|min:1|max:28|nullable',
        ]);
        
        // Update & Save
        $saving->update($validated);
        
        // Refresh to get updated data
        $saving->refresh();
        
        return response()->json([
            'success' => true,
            'message' => 'Savings goal updated successfully',
            'saving' => $saving
        ]);
    }

    /**
     * DELETE /api/savings/{saving}
     * Delete a savings goal
     */
    public function destroy(Saving $saving)
    {
        // Authorization Check
        if (request()->user()->id !== $saving->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You can only delete your own savings goals.'
            ], 403);
        }

        try {
            $saving->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Savings goal deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete savings goal'
            ], 500);
        }
    }
}