<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Saving;
use Illuminate\Http\Request;

class SavingController extends Controller
{
    // List all savings (for all users)
    // public function index()
    // {
    //     $savings = Saving::with('user')->latest()->get();
    //     return view('admin.savings.index', compact('savings'));
    // }

    public function index()
    {
        // 'user' ko load karein aur 'contributions' ka count lein
        $savings = Saving::with('user')->withCount('contributions')->latest()->paginate(15);
        return view('admin.savings.index', compact('savings'));
    }
    // Show a single saving goal with contributions
    public function show($id)
    {
        $goal = Saving::with(['contributions', 'user'])->findOrFail($id);
        return view('admin.savings.show', compact('goal'));
    }

    // Admin can delete a goal
    public function destroy($id)
    {
        $goal = Saving::findOrFail($id);
        $goal->delete();

        return redirect()->route('admin.savings.index')->with('success', 'Saving goal deleted successfully!');
    }


    // Show edit form
public function edit($id)
{
    $goal = Saving::findOrFail($id);
    return view('admin.savings.edit', compact('goal'));
}

// Update goal
public function update(Request $request, $id)
{
    $data = $request->validate([
        'goal_name' => 'required|string|max:255',
        'target_amount' => 'required|numeric|min:1',
        'target_month' => 'required|date_format:Y-m',
    ]);

    $goal = Saving::findOrFail($id);
    $goal->update($data);

    return redirect()->route('admin.savings.index')->with('success', 'Saving goal updated successfully!');
}
// Show create form
public function create()
{
    // Load all users so admin can assign a goal
    $users = \App\Models\User::all();
    return view('admin.savings.create', compact('users'));
}

// Store new saving goal
public function store(Request $request)
{
    $data = $request->validate([
        'user_id' => 'required|exists:users,id',
        'goal_name' => 'required|string|max:255',
        'target_amount' => 'required|numeric|min:1',
        'target_month' => 'required|date_format:Y-m',
    ]);

    Saving::create($data);

    return redirect()->route('admin.savings.index')->with('success', 'New saving goal created successfully!');
}

}
