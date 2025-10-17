<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Investment;
use Illuminate\Support\Facades\Auth;

class InvestmentController extends Controller
{
    public function index() {
        $investments = Investment::where('user_id', Auth::id())
            ->orderBy('investment_date','desc')
            ->get();
        return view('user.investments.index', compact('investments'));
    }

    public function create() {
        return view('user.investments.create');
    }

    public function store(Request $request) {
        $request->validate([
            'investment_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'investment_date' => 'required|date',
            'type' => 'required|in:stocks,mutual fund,fixed deposit,others'
        ]);

        Investment::create([
            'user_id' => Auth::id(),
            'investment_name' => $request->investment_name,
            'amount' => $request->amount,
            'investment_date' => $request->investment_date,
            'current_value' => $request->current_value ?? $request->amount,
            'type' => $request->type,
            'notes' => $request->notes
        ]);

        return redirect()->route('investments.index')->with('success','Investment added successfully');
    }

    public function edit(Investment $investment) {
        return view('user.investments.edit', compact('investment'));
    }

    public function update(Request $request, Investment $investment) {
        $request->validate([
            'investment_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'investment_date' => 'required|date',
            'type' => 'required|in:stocks,mutual fund,fixed deposit,others'
        ]);

        $investment->update($request->only(['investment_name','amount','investment_date','current_value','type','notes']));

        return redirect()->route('investments.index')->with('success','Investment updated successfully');
    }

    public function destroy(Investment $investment) {
        $investment->delete();
        return redirect()->route('investments.index')->with('success','Investment deleted successfully');
    }
}
