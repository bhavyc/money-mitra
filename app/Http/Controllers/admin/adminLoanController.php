<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class adminLoanController extends Controller
{
    //   public function index()
    // {
    //     $loans = Loan::with('user')
    //                  ->orderBy('loan_date', 'desc')
    //                  ->get();

    //     $borrowed = $loans->where('loan_type', 'borrowed')->values();
    //     $lent = $loans->where('loan_type', 'lent')->values();

    //     return view('admin.loans.loans', compact('borrowed', 'lent', 'loans'));
    // }
//    public function index()
//     {
//         // 'user' ko load karein aur 'payments' aur 'installments' ka count lein
//         $loans = Loan::with('user')
//                      ->withCount(['payments', 'installments'])
//                      ->orderBy('loan_date', 'desc')
//                      ->paginate(15);
        
//         // loans.loans view file ko call karein
//         return view('admin.loans.loans', compact('loans'));
//     }
    /**
     * Show loans for a specific user.
     */

       public function settle(Loan $loan)
    {
        if ($loan->status === 'completed') {
            return back()->with('error', 'This loan is already completed.');
        }

        if ($loan->remaining_balance > 0) {
            return back()->with('error', "Loan has an outstanding balance of ₹{$loan->remaining_balance}.");
        }

        DB::beginTransaction();
        try {
            // Calculate final values before changing status
            $totalInterest = ceil($loan->total_interest);
            $totalLateFees = ceil($loan->total_late_fee);
            $totalAmount = $totalInterest + $totalLateFees;

            // Store snapshot values
            $loan->settled_interest = $totalInterest;
            $loan->settled_late_fee = $totalLateFees;
            $loan->settled_at = now();
            $loan->status = 'completed';
            $loan->save();

            // Create corresponding income/expense record
            if ($totalAmount > 0) {
                $description = "Interest & Fees for Loan #{$loan->id} settled by admin";
                if ($loan->loan_type === 'lent') {
                    // Interest earned is INCOME
                    \App\Models\Income::create([
                        'user_id' => $loan->user_id,
                        'source' => "Interest from {$loan->party_name}",
                        'amount' => $totalAmount,
                        'income_date' => now()->format('Y-m-d'),
                        'notes' => $description,
                        'loan_id' => $loan->id,
                    ]);
                } else {
                    // Interest paid is EXPENSE
                    \App\Models\Expense::create([
                        'user_id' => $loan->user_id,
                        'description' => "Interest to {$loan->party_name}",
                        'amount' => $totalAmount,
                        'expense_date' => now()->format('Y-m-d'),
                        'category' => 'Interest & Fees',
                        'status' => 'approved',
                        'notes' => $description,
                        'loan_id' => $loan->id,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.loans.show', $loan->id)->with('success', 'Loan settled successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to settle loan: ' . $e->getMessage());
        }
    }

    public function userLoans($id)
    {
        $user = User::findOrFail($id);
        $loans = Loan::where('user_id', $id)
                     ->orderBy('loan_date', 'desc')
                     ->get();

        $borrowed = $loans->where('loan_type', 'borrowed')->values();
        $lent = $loans->where('loan_type', 'lent')->values();

        return view('admin.loans.user_loans', compact('user', 'borrowed', 'lent'));
    }
/*
    /**
     * Delete a loan.
     */
     

    /**
     * Record a payment manually (on behalf of the user).
     */
    public function storePayment(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date_format:Y-m-d',
            'notes' => 'nullable|string',
        ]);

        if ($validated['amount'] > $loan->remaining_balance) {
            return back()->with('error', 'Payment amount exceeds remaining balance.');
        }

        DB::beginTransaction();
        try {
            LoanPayment::create([
                'loan_id' => $loan->id,
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'],
            ]);

            $loan->remaining_balance -= $validated['amount'];
            if ($loan->remaining_balance <= 0) {
                $loan->status = 'completed';
            }
            $loan->save();

            DB::commit();

            return redirect()->route('admin.loans.show', $loan->id)
                             ->with('success', 'Payment added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to add payment.');
        }
    }
     



     public function index()
    {
        $loans = Loan::with('user')->withCount(['payments', 'installments'])
                     ->orderBy('loan_date', 'desc')->paginate(15);
        return view('admin.loans.loans', compact('loans'));
    }

    public function create()
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.loans.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'loan_type' => 'required|in:borrowed,lent',
            'party_name' => 'required|string|max:255',
            'principal_amount' => 'required|numeric|min:0.01',
            'interest_rate' => 'nullable|numeric|min:0',
            'loan_date' => 'required|date_format:Y-m-d',
            'due_date' => 'nullable|date_format:Y-m-d|after_or_equal:loan_date',
            'interest_type' => 'nullable|in:simple,compound',
            'compound_frequency' => 'nullable|in:monthly,quarterly,yearly',
            'late_fee_amount' => 'nullable|numeric|min:0',
            'late_fee_type' => 'nullable|in:fixed,percentage,daily',
            'has_installments' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);
        
        $validated['has_installments'] = $request->has('has_installments') ? 1 : 0;
        $validated['remaining_balance'] = $validated['principal_amount'];
        $validated['status'] = 'active';

        Loan::create($validated);
        return redirect()->route('admin.loans.index')->with('success', 'Loan created successfully.');
    }

    public function show(Loan $loan)
    {
         
        $loan->load(['user', 'payments', 'installments']);
        return view('admin.loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.loans.edit', compact('loan', 'users'));
    }

    public function update(Request $request, Loan $loan)
    {
        $validated = $request->validate([ 'user_id' => 'required|exists:users,id', 'loan_type' => 'required|in:borrowed,lent', 'party_name' => 'required|string|max:255', 'principal_amount' => 'required|numeric|min:0.01', 'interest_rate' => 'nullable|numeric|min:0', 'loan_date' => 'required|date_format:Y-m-d', 'due_date' => 'nullable|date_format:Y-m-d|after_or_equal:loan_date', 'interest_type' => 'nullable|in:simple,compound', 'compound_frequency' => 'nullable|in:monthly,quarterly,yearly', 'late_fee_amount' => 'nullable|numeric|min:0', 'late_fee_type' => 'nullable|in:fixed,percentage,daily', 'has_installments' => 'nullable|boolean', 'notes' => 'nullable|string', ]);
        
        $validated['has_installments'] = $request->has('has_installments') ? 1 : 0;
        
        $amountPaid = $loan->principal_amount - $loan->remaining_balance;
        if ($validated['principal_amount'] < $amountPaid) {
            return back()->withErrors(['principal_amount' => "New principal cannot be less than the amount already paid (₹{$amountPaid})."]);
        }
        $validated['remaining_balance'] = $validated['principal_amount'] - $amountPaid;

        $loan->update($validated);
        return redirect()->route('admin.loans.show', $loan->id)->with('success', 'Loan updated successfully.');
    }

    public function destroy(Loan $loan)
    {
        if ($loan->payments()->count() > 0) { return back()->with('error', 'Cannot delete loan with existing payments.'); }
        $loan->installments()->delete();
        $loan->delete();
        return redirect()->route('admin.loans.index')->with('success', 'Loan deleted successfully.');
    }
    
}
