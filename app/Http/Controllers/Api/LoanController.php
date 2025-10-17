<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\LoanPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource. Returns JSON.
     */
    public function index()
    {
        $user = Auth::user();
        $loans = Loan::where('user_id', $user->id)
                     ->orderBy('loan_date', 'desc')
                     ->get();

        return response()->json([
            'success' => true,
            'borrowed' => $loans->where('loan_type', 'borrowed')->values(),
            'lent' => $loans->where('loan_type', 'lent')->values(),
        ]);
    }

    /**
     * Store a newly created resource in storage. Returns JSON.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_type' => 'required|in:borrowed,lent',
            'party_name' => 'required|string|max:255',
            'principal_amount' => 'required|numeric|min:0.01',
            'interest_rate' => 'nullable|numeric|min:0',
            'loan_date' => 'required|date_format:Y-m-d',
            'due_date' => 'nullable|date_format:Y-m-d|after_or_equal:loan_date',
            'notes' => 'nullable|string',
        ]);

        $loan = Loan::create([
            'user_id' => Auth::id(),
            'remaining_balance' => $validated['principal_amount'], // Automatically set remaining balance
            'loan_type' => $validated['loan_type'],
            'party_name' => $validated['party_name'],
            'principal_amount' => $validated['principal_amount'],
            'interest_rate' => $validated['interest_rate'] ?? 0,
            'loan_date' => $validated['loan_date'],
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Loan created successfully',
            'loan' => $loan,
        ], 201);
    }

    /**
     * Display the specified resource. Returns JSON.
     */
    public function show(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $loan->load('payments'); // Eager load payments relationship

        return response()->json(['success' => true, 'loan' => $loan]);
    }

    /**
     * Remove the specified resource from storage. Returns JSON.
     */
    public function destroy(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $loan->delete();

        return response()->json(['success' => true, 'message' => 'Loan deleted successfully']);
    }

    /**
     * Add a payment to a specific loan. Returns JSON.
     */
    public function storePayment(Request $request, Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date_format:Y-m-d',
            'notes' => 'nullable|string',
        ]);

        if ($validated['amount'] > $loan->remaining_balance) {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount cannot exceed the remaining balance.',
            ], 422);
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

            return response()->json([
                'success' => true,
                'message' => 'Payment recorded successfully.',
                'loan' => $loan->fresh('payments'), // Return updated loan with all payments
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to record payment.',
            ], 500);
        }
    }
}