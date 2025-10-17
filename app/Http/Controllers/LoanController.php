<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index() {
        $loans = Loan::where('user_id', Auth::id())
            ->orderBy('start_date','desc')
            ->get();
        return view('user.loans.index', compact('loans'));
    }

    public function create() {
        return view('user.loans.create');
    }

    public function store(Request $request) {
        $request->validate([
            'lender_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'interest_rate' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'due_date' => 'nullable|date',
            'status' => 'required|in:active,closed'
        ]);

        Loan::create([
            'user_id' => Auth::id(),
            'lender_name' => $request->lender_name,
            'amount' => $request->amount,
            'interest_rate' => $request->interest_rate ?? 0,
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        return redirect()->route('loans.index')->with('success','Loan added successfully');
    }

    public function edit(Loan $loan) {
        return view('user.loans.edit', compact('loan'));
    }

    public function update(Request $request, Loan $loan) {
        $request->validate([
            'lender_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'interest_rate' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'due_date' => 'nullable|date',
            'status' => 'required|in:active,closed'
        ]);

        $loan->update($request->only(['lender_name','amount','interest_rate','start_date','due_date','status','notes']));

        return redirect()->route('loans.index')->with('success','Loan updated successfully');
    }

    public function destroy(Loan $loan) {
        $loan->delete();
        return redirect()->route('loans.index')->with('success','Loan deleted successfully');
    }
}
