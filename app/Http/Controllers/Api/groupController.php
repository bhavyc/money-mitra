<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Group;
use App\Models\Expense;
use App\Models\GroupMember;
use App\Models\User;
use Carbon\Carbon;

class GroupController extends Controller
{
    /**
     * GET /api/groups
     * Get all groups of the authenticated user with budget and members
     */
    public function index()
{
    $user = Auth::user();

    // Use withSum to eager load the sum of expenses in an efficient way.
    // This solves the N+1 query problem.
    $groups = $user->groups()
        ->withSum('expenses', 'amount') // <-- The magic is here!
        ->with('members') // Eager load members to avoid another N+1
        ->get()
        ->map(function ($group) {
            // Laravel automatically makes the sum available as 'expenses_sum_amount'
            $totalSpent = $group->expenses_sum_amount ?? 0;

            // Use the budget_left field if it exists, otherwise calculate it.
            $budgetLeft = $group->budget_left !== null
                ? $group->budget_left
                : max($group->budget - $totalSpent, 0);

            // This structure now matches the Flutter model's expectations better.
            return [
                'id'             => $group->id,
                'name'           => $group->name,
                'created_by'     => $group->created_by,
                'is_permanent'   => (bool) $group->permanent, // Cast to boolean
                'created_at'     => $group->created_at->toIso8601String(),
                'budget'         => (float) $group->budget, // Cast to float
                'total_spent'    => (float) $totalSpent, // Cast to float
                'budget_left'    => (float) $budgetLeft, // Cast to float
                'category'       => $group->category,
                // We're returning an empty members array to match the Flutter model's
                // expectation that members will be fetched on the detail screen.
                'members'        => [],
            ];
        });

    return response()->json([
        'success' => true,
        'groups'  => $groups,
    ]);
}

    /**
     * POST /api/groups
     * Create a new group
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'budget'      => 'required|numeric|min:0',
            'permanent'   => 'sometimes|boolean',
            'category'    => 'required|in:expense,income,loans,investment',
        ]);

        $user = Auth::user();

        $group = $user->groups()->create([
            'name'                  => $request->name,
            'description'           => $request->description,
            'budget'                => $request->budget,
            'budget_left'           => $request->budget,
            'permanent'             => $request->has('permanent') ? true : false,
            'created_by'            => $user->id,
            'category'              => $request->category,
            'carry_forward_balance' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Group created successfully',
            'group'   => $group,
        ]);
    }


    // START OF ADDED CODE 
    /** 
     * GET /api/groups/{id} 
     * Get details for a single group 
     */ 
    public function show($id) 
    { 
        $user = Auth::user(); 
         
        // Find the group, but ensure the current user is actually a member of it. 
        $group = $user->groups()->with(['expenses', 'members'])->findOrFail($id); 
 
        // This logic is the same as the `index` method, just for a single group. 
        $totalSpent = $group->expenses()->sum('amount'); 
        $budgetLeft = $group->budget_left !== null 
            ? $group->budget_left 
            : max($group->budget - $totalSpent, 0); 
 
        // Add the fields Flutter expects 
        $groupData = [ 
            'id'             => $group->id, 
            'name'           => $group->name, 
            'description'    => $group->description, 
            'budget'         => $group->budget, 
            'created_by'     => $group->created_by, 
            'is_permanent'   => $group->permanent, 
            'created_at'     => $group->created_at->toIso8601String(), 
            'total_spent'    => $totalSpent, 
            'budget_left'    => $budgetLeft, 
            'carry_forward'  => $group->carry_forward_balance, 
            'category'       => $group->category, 
            'members'        => $group->members->pluck('name'), 
        ]; 
         
        return response()->json([ 
            'success' => true, 
            'group'   => $groupData, 
        ]); 
    }
    
    public function update(Request $request, $id) {
        $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'description' => 'nullable|string|max:255',
        'budget' => 'sometimes|required|numeric|min:0',
        'permanent' => 'sometimes|boolean',
        'category' => 'sometimes|required|in:expense,income,loans,investment',
        ]);
        
        $group = Group::findOrFail($id);
        $user = Auth::user();
        
        // START OF MODIFIED CODE - Better Authorization
        // Only the creator of the group can update it.
        if ($group->created_by !== $user->id) {
        return response()->json(['success' => false, 'message' => 'Unauthorized. Only the group admin can edit details.'], 403);
        }
        // END OF MODIFIED CODE
        
        // Calculate budget difference if budget is being updated
        if ($request->has('budget')) {
        $difference = $request->budget - $group->budget;
        $group->budget_left = max($group->budget_left + $difference, 0);
        }
        
        // Update the group with only the fields that were sent in the request
        $group->fill($request->only(['name', 'description', 'budget', 'permanent', 'category']));
        $group->save();
        
        return response()->json([
        'success' => true,
        'message' => 'Group updated successfully',
        'group' => $group,
        ]);
        }
    /**
     * PATCH /api/groups/{id}/budget
     * Update only the budget (AJAX style)
     */
    public function updateBudget(Request $request, $id)
    {
        $request->validate([
            'budget' => 'required|numeric|min:0',
        ]);

        $group = Group::findOrFail($id);

        if ($group->created_by !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $difference         = $request->budget - $group->budget;
        $group->budget      = $request->budget;
        $group->budget_left = max($group->budget_left + $difference, 0);
        $group->save();

        return response()->json([
            'success'       => true,
            'message'       => 'Budget updated successfully',
            'budget'        => $group->budget,
            'budget_left'   => $group->budget_left,
        ]);
    }

    /**
     * POST /api/groups/{groupId}/members
     * Add a member to group
     */
    public function addMember(Request $request, $groupId)
    {
        $group = Group::findOrFail($groupId);

        if ($group->created_by !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'phone_number' => 'required|string|exists:users,phone_number',
        ]);

        $user = User::where('phone_number', $validated['phone_number'])->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $exists = GroupMember::where('group_id', $groupId)
            ->where('user_id', $user->id)
            ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'User already a member']);
        }

        GroupMember::create([
            'group_id' => $groupId,
            'user_id'  => $user->id,
        ]);

        return response()->json(['success' => true, 'message' => 'Member added successfully']);
    }

    /**
     * GET /api/groups/{groupId}/monthly-expenses
     * Get monthly expenses of a group
     */
    public function monthlyExpenses($groupId)
    {
        $group = Group::with('users')->findOrFail($groupId);

        if (!$group->users->contains(auth()->id())) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $startDate = Carbon::now()->startOfMonth();
        $endDate   = Carbon::now()->endOfMonth();

        $userExpenses = $group->users->map(function ($user) use ($groupId, $startDate, $endDate) {
            $spent = $user->expenses()
                ->where('group_id', $groupId)
                ->whereBetween('expense_date', [$startDate, $endDate])
                ->sum('amount');

            return [
                'name'  => $user->name,
                'spent' => $spent,
            ];
        });

        return response()->json([
            'success'        => true,
            'group'          => $group->name,
            'user_expenses'  => $userExpenses,
            'total_spent'    => $userExpenses->sum('spent'),
            'budget'         => $group->budget,
            'budget_left'    => $group->budget_left,
        ]);
    }

    /**
     * DELETE /api/groups/{id}
     * Delete a group
     */
    public function destroy($id)
    {
        $user  = Auth::user();
        $group = $user->groups()->findOrFail($id);
        $group->delete();

        return response()->json(['success' => true, 'message' => 'Group deleted successfully']);
    }

    /**
     * GET /api/groups/{id}/users
     * Get all users of a group
     */
    public function getUsers($id)
    {
        $group = Group::with('users')->find($id);

        if (!$group) {
            return response()->json(['success' => false, 'message' => 'Group not found'], 404);
        }

        $users = $group->users->map(function ($user) {
            return [
                'id'   => $user->id,
                'name' => $user->name,
            ];
        });

        return response()->json(['success' => true, 'users' => $users]);
    }

    /**
     * GET /api/groups/{groupId}/monthly-analytics
     * Get monthly analytics (weekly + category wise)
     */
    public function monthlyAnalytics($groupId)
    {
        $group = Group::with('users')->findOrFail($groupId);

        if (!$group->users->contains(auth()->id())) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        $weeklyExpenses = Expense::selectRaw('YEAR(expense_date) as year, WEEK(expense_date,1) as week, SUM(amount) as total')
            ->where('group_id', $groupId)
            ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->groupBy('year', 'week')
            ->orderBy('week')
            ->get();

        $categoryExpenses = Expense::selectRaw('category, SUM(amount) as total')
            ->where('group_id', $groupId)
            ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->groupBy('category')
            ->get();

        return response()->json([
            'success'          => true,
            'group'            => $group->name,
            'weekly_expenses'  => $weeklyExpenses,
            'category_expenses'=> $categoryExpenses,
        ]);
    }

    /**
     * GET /api/groups/{groupId}/yearly-analytics
     * Get yearly analytics (year wise + category wise)
     */
    public function yearlyAnalytics($groupId)
    {
        $group = Group::with('users')->findOrFail($groupId);

        if (!$group->users->contains(auth()->id())) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $yearlyExpenses = Expense::selectRaw('YEAR(expense_date) as year, SUM(amount) as total_yearly_expense')
            ->where('group_id', $groupId)
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        $categoryExpenses = Expense::selectRaw('category, SUM(amount) as total')
            ->where('group_id', $groupId)
            ->groupBy('category')
            ->pluck('total', 'category');

        return response()->json([
            'success'           => true,
            'group'             => $group->name,
            'yearly_expenses'   => $yearlyExpenses,
            'category_expenses' => $categoryExpenses,
        ]);
    }

    public function leave(Request $request, $id) 
    { 
        $user = $request->user(); 
        $group = Group::findOrFail($id); 
 
        // The `detach` method removes the entry from the pivot table (`groups_member`) 
        $user->groups()->detach($group->id); 
 
        // Optional: If the creator leaves, you might want to assign a new admin 
        // or handle it in some way. For now, we just let them leave. 
 
        return response()->json([ 
            'success' => true, 
            'message' => 'You have successfully left the group.' 
        ]); 
    }



}
