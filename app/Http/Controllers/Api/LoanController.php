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
     * Store a newly created resource in storage.
     * 
     * ✅ IMPORTANT: This expects dates in 'Y-m-d' format from Flutter
     * The validation rule 'date_format:Y-m-d' ensures this
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_type' => 'required|in:borrowed,lent',
            'party_name' => 'required|string|max:255',
            'principal_amount' => 'required|numeric|min:0.01',
            'interest_rate' => 'nullable|numeric|min:0',
            'loan_date' => 'required|date_format:Y-m-d', // ✅ Expects YYYY-MM-DD
            'due_date' => 'nullable|date_format:Y-m-d|after_or_equal:loan_date', // ✅ Expects YYYY-MM-DD
            'notes' => 'nullable|string',
            'interest_type' => 'nullable|in:simple,compound',
            'compound_frequency' => 'nullable|in:monthly,quarterly,yearly',
            'interest_application' => 'nullable|in:fixed,dynamic',
            'late_fee_amount' => 'nullable|numeric|min:0',
            'late_fee_type' => 'nullable|in:fixed,percentage,daily',
            'has_installments' => 'nullable|boolean',
            'installment_count' => 'nullable|integer|min:2',
            'installment_frequency' => 'nullable|string',
        ]);

        $loan = Loan::create([
            'user_id' => Auth::id(),
            'remaining_balance' => $validated['principal_amount'],
            'loan_type' => $validated['loan_type'],
            'party_name' => $validated['party_name'],
            'principal_amount' => $validated['principal_amount'],
            'interest_rate' => $validated['interest_rate'] ?? 0,
            'loan_date' => $validated['loan_date'], // ✅ Stored as YYYY-MM-DD
            'due_date' => $validated['due_date'] ?? null, // ✅ Stored as YYYY-MM-DD
            'notes' => $validated['notes'] ?? null,
            'interest_type' => $validated['interest_type'] ?? 'simple',
            'compound_frequency' => $validated['compound_frequency'] ?? null,
            'interest_application' => $validated['interest_application'] ?? 'fixed',
            'late_fee_amount' => $validated['late_fee_amount'] ?? 0,
            'late_fee_type' => $validated['late_fee_type'] ?? 'fixed',
            'has_installments' => $validated['has_installments'] ?? false,
            'installment_count' => $validated['installment_count'] ?? null,
            'installment_frequency' => $validated['installment_frequency'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Loan created successfully',
            'loan' => $loan->fresh(), // ✅ Returns with appended attributes
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $loan->load('payments');

        return response()->json([
            'success' => true,
            'loan' => $loan,
            'payments' => $loan->payments
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to update this loan.'
            ], 403);
        }

        $validated = $request->validate([
            'loan_type' => 'required|in:borrowed,lent',
            'party_name' => 'required|string|max:255',
            'principal_amount' => 'required|numeric|min:0.01',
            'interest_rate' => 'nullable|numeric|min:0|max:100',
            'loan_date' => 'required|date_format:Y-m-d', // ✅ Expects YYYY-MM-DD
            'due_date' => 'nullable|date_format:Y-m-d|after_or_equal:loan_date', // ✅ Expects YYYY-MM-DD
            'notes' => 'nullable|string',
            'interest_type' => 'nullable|in:simple,compound',
            'compound_frequency' => 'nullable|in:monthly,quarterly,yearly',
            'interest_application' => 'nullable|in:fixed,dynamic',
            'late_fee_amount' => 'nullable|numeric|min:0',
            'late_fee_type' => 'nullable|in:fixed,percentage,daily',
            'has_installments' => 'nullable|boolean',
            'installment_count' => 'nullable|integer|min:2',
            'installment_frequency' => 'nullable|string',
        ]);

        $amountPaid = $loan->principal_amount - $loan->remaining_balance;

        if ($validated['principal_amount'] < $amountPaid) {
            return response()->json([
                'success' => false,
                'message' => "Principal amount cannot be less than the amount already paid (₹{$amountPaid})",
                'errors' => [
                    'principal_amount' => ["Amount already paid is ₹{$amountPaid}. New principal must be at least this amount."]
                ]
            ], 422);
        }

        $remainingBalance = $loan->remaining_balance;
        if ($validated['principal_amount'] != $loan->principal_amount) {
            $remainingBalance = $validated['principal_amount'] - $amountPaid;
        }

        $loan->update([
            'loan_type' => $validated['loan_type'],
            'party_name' => $validated['party_name'],
            'principal_amount' => $validated['principal_amount'],
            'remaining_balance' => $remainingBalance,
            'interest_rate' => $validated['interest_rate'] ?? 0,
            'loan_date' => $validated['loan_date'],
            'due_date' => $validated['due_date'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'interest_type' => $validated['interest_type'] ?? 'simple',
            'compound_frequency' => $validated['compound_frequency'] ?? null,
            'interest_application' => $validated['interest_application'] ?? 'fixed',
            'late_fee_amount' => $validated['late_fee_amount'] ?? 0,
            'late_fee_type' => $validated['late_fee_type'] ?? 'fixed',
            'has_installments' => $validated['has_installments'] ?? false,
            'installment_count' => $validated['installment_count'] ?? null,
            'installment_frequency' => $validated['installment_frequency'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Loan updated successfully',
            'loan' => $loan->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete this loan.'
            ], 403);
        }

        $paymentsCount = $loan->payments()->count();
        if ($paymentsCount > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete loan with existing payments. Please remove all payments first or settle the loan instead.'
            ], 409);
        }

        $loan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Loan deleted successfully'
        ]);
    }

/**
 * Settle a loan (mark as completed).
 * ✅ Records interest and late fees as income/expense when settling
 * ✅ Stores snapshot values to prevent data integrity issues
 */
public function settle(Loan $loan)
{
    if ($loan->user_id !== Auth::id()) {
        return response()->json([
            'success' => false,
            'message' => 'You do not have permission to settle this loan.'
        ], 403);
    }

    if ($loan->status === 'completed') {
        return response()->json([
            'success' => false,
            'message' => 'This loan is already marked as completed.'
        ], 409);
    }

    if ($loan->remaining_balance > 0) {
        return response()->json([
            'success' => false,
            'message' => "Loan still has an outstanding balance of ₹{$loan->remaining_balance}. Please record all payments first."
        ], 409);
    }

    \Log::info('🔵 SETTLE METHOD CALLED', [
        'loan_id' => $loan->id,
        'party_name' => $loan->party_name,
        'loan_type' => $loan->loan_type,
        'status_before' => $loan->status,
    ]);

    DB::beginTransaction();
    try {
        // ✅ STEP 1: Calculate interest and late fees BEFORE changing status
        // This is crucial - we must calculate while loan is still 'active'
        $totalInterest = ceil($loan->total_interest);
        $totalLateFees = ceil($loan->total_late_fee);
        $totalAmount = $totalInterest + $totalLateFees;

        \Log::info('💰 SETTLEMENT CALCULATIONS (BEFORE STATUS CHANGE)', [
            'loan_id' => $loan->id,
            'status' => $loan->status,
            'is_overdue' => $loan->isOverdue(),
            'days_overdue' => $loan->days_overdue,
            'total_interest' => $totalInterest,
            'total_late_fees' => $totalLateFees,
            'total_amount' => $totalAmount,
        ]);

        // ✅ STEP 2: Store the calculated values as snapshots
        // These values are frozen and won't change even if status changes
        $loan->settled_interest = $totalInterest;
        $loan->settled_late_fee = $totalLateFees;
        $loan->settled_at = now();
        $loan->status = 'completed';
        $loan->save();

        \Log::info('📸 SETTLEMENT SNAPSHOT SAVED', [
            'loan_id' => $loan->id,
            'settled_interest' => $loan->settled_interest,
            'settled_late_fee' => $loan->settled_late_fee,
            'settled_at' => $loan->settled_at,
            'status_after' => $loan->status,
        ]);

        // ✅ STEP 3: Create income/expense record with the snapshot values
        if ($totalAmount > 0) {
            \Log::info('📝 CREATING INCOME/EXPENSE RECORD', [
                'loan_id' => $loan->id,
                'amount' => $totalAmount,
                'type' => $loan->loan_type === 'lent' ? 'INCOME' : 'EXPENSE',
            ]);

            // Build description
            $description = [];
            if ($totalInterest > 0) {
                $description[] = "Interest: ₹" . number_format($totalInterest, 2);
            }
            if ($totalLateFees > 0) {
                $description[] = "Late Fees: ₹" . number_format($totalLateFees, 2);
            }
            $descriptionText = implode(" | ", $description) . " (Loan #{$loan->id} settled)";

            if ($loan->loan_type === 'lent') {
                \Log::info('✅ CREATING INCOME RECORD');

                // User LENT money → Interest + Late Fees = INCOME
                $income = \App\Models\Income::create([
                    'user_id' => $loan->user_id,
                    'source' => "Interest & Late Fees from {$loan->party_name}",
                    'amount' => $totalAmount,
                    'income_date' => now()->format('Y-m-d'),
                    'notes' => $descriptionText,
                    'loan_id' => $loan->id,
                ]);
                
                \Log::info('✅ INCOME CREATED SUCCESSFULLY', [
                    'income_id' => $income->id,
                    'amount' => $income->amount,
                    'source' => $income->source,
                ]);
            } else {
                \Log::info('✅ CREATING EXPENSE RECORD');

                // User BORROWED money → Interest + Late Fees = EXPENSE
                $expense = \App\Models\Expense::create([
                    'user_id' => $loan->user_id,
                    'description' => "Interest & Late Fees to {$loan->party_name}",
                    'amount' => $totalAmount,
                    'expense_date' => now()->format('Y-m-d'),
                    'category' => 'Interest & Fees',
                    'status' => 'approved',
                    'notes' => $descriptionText,
                    'loan_id' => $loan->id,
                ]);
                
                \Log::info('✅ EXPENSE CREATED SUCCESSFULLY', [
                    'expense_id' => $expense->id,
                    'amount' => $expense->amount,
                    'description' => $expense->description,
                ]);
            }

            \Log::info('✅ INCOME/EXPENSE CREATION COMPLETE');
        } else {
            \Log::info('⚠️ NO INCOME/EXPENSE TO CREATE', [
                'reason' => 'totalAmount = 0',
                'total_interest' => $totalInterest,
                'total_late_fees' => $totalLateFees,
            ]);
        }

        DB::commit();

        \Log::info('✅ TRANSACTION COMMITTED SUCCESSFULLY', [
            'loan_id' => $loan->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Loan settled successfully! ' . ($totalAmount > 0 ? "₹{$totalAmount} recorded to " . ($loan->loan_type === 'lent' ? 'income' : 'expense') : 'No interest or fees to record.'),
            'loan' => $loan->fresh(),
            'amount_recorded' => $totalAmount,
            'breakdown' => [
                'interest' => $totalInterest,
                'late_fees' => $totalLateFees,
                'total' => $totalAmount,
            ],
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('❌ SETTLEMENT FAILED', [
            'loan_id' => $loan->id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to settle loan: ' . $e->getMessage(),
        ], 500);
    }
}

    /**
     * Add a payment to a specific loan.
     * 
     * ✅ IMPORTANT: Expects payment_date in 'Y-m-d' format
     */
public function storePayment(Request $request, Loan $loan)
{
    if ($loan->user_id !== Auth::id()) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 403);
    }

    if ($loan->status === 'completed') {
        return response()->json([
            'success' => false,
            'message' => 'Cannot add payment to a completed loan.'
        ], 422);
    }

    // ✅ OPTION B: Block payments if principal is already paid
    if ($loan->remaining_balance <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Principal is fully paid. Please settle the loan to finalize interest and late fees.'
        ], 422);
    }

    $validated = $request->validate([
        'amount' => 'required|numeric|min:0.01',
        'payment_date' => 'required|date_format:Y-m-d',
        'notes' => 'nullable|string',
    ]);

    // ✅ Only allow payment up to remaining balance
    if ($validated['amount'] > ($loan->remaining_balance + 1.0)) {
        return response()->json([
            'success' => false,
            'message' => "Payment amount (₹{$validated['amount']}) cannot exceed the principal balance (₹{$loan->remaining_balance}).",
        ], 422);
    }

    DB::beginTransaction();
    try {
        // ✅ Record the payment
        LoanPayment::create([
            'loan_id' => $loan->id,
            'amount' => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'notes' => $validated['notes'],
        ]);

        // ✅ Deduct from principal only
        $loan->remaining_balance -= $validated['amount'];
        
        if ($loan->remaining_balance < 0) {
            $loan->remaining_balance = 0;
        }
        
        $loan->save();
        
        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Payment recorded successfully.',
            'loan' => $loan->fresh('payments'),
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Payment failed', ['error' => $e->getMessage()]);
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to record payment: ' . $e->getMessage(),
        ], 500);
    }
}

    /**
     * Create installments for a loan
     */
    public function createInstallments(Request $request, Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($loan->installments()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Loan already has installments. Delete existing installments first.'
            ], 409);
        }

        $validated = $request->validate([
            'installment_count' => 'required|integer|min:2',
            'frequency' => 'required|in:weekly,monthly',
        ]);

        $count = $validated['installment_count'];
        $frequency = $validated['frequency'];
        $installmentAmount = $loan->principal_amount / $count;
        
        // ✅ Parse loan_date as date only (no time)
        $startDate = Carbon::parse($loan->loan_date)->startOfDay();
        $installments = [];

        DB::beginTransaction();
        try {
            for ($i = 1; $i <= $count; $i++) {
                if ($frequency === 'weekly') {
                    $dueDate = $startDate->copy()->addWeeks($i);
                } else {
                    $dueDate = $startDate->copy()->addMonths($i);
                }

                $installments[] = LoanInstallment::create([
                    'loan_id' => $loan->id,
                    'installment_number' => $i,
                    'amount' => round($installmentAmount, 2),
                    'due_date' => $dueDate->format('Y-m-d'), // ✅ Store as YYYY-MM-DD
                    'status' => 'pending',
                ]);
            }

            $loan->update([
                'has_installments' => true,
                'installment_count' => $count,
                'installment_frequency' => $frequency,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Installments created successfully',
                'installments' => $installments,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create installments: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all installments for a loan
     */
    public function getInstallments(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $installments = $loan->installments()->orderBy('installment_number')->get();

        return response()->json([
            'success' => true,
            'installments' => $installments,
        ]);
    }

    /**
     * Pay an installment
     */
    public function payInstallment(Request $request, Loan $loan, LoanInstallment $installment)
    {
        if ($loan->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($installment->loan_id !== $loan->id) {
            return response()->json([
                'success' => false,
                'message' => 'Installment does not belong to this loan'
            ], 400);
        }

        if ($installment->status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Installment is already paid'
            ], 409);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'nullable|date_format:Y-m-d', // ✅ Expects YYYY-MM-DD
            'notes' => 'nullable|string',
        ]);

        $amount = $validated['amount'];
        $paymentDate = $validated['payment_date'] ?? now()->format('Y-m-d');

        DB::beginTransaction();
        try {
            $installment->paid_amount = ($installment->paid_amount ?? 0) + $amount;
            
            if ($installment->paid_amount >= $installment->amount) {
                $installment->status = 'paid';
                $installment->paid_date = $paymentDate;
            }
            
            $installment->notes = $validated['notes'] ?? $installment->notes;
            $installment->save();

            $loan->remaining_balance -= $amount;
            if ($loan->remaining_balance <= 0) {
                $loan->status = 'completed';
            }
            $loan->save();

            LoanPayment::create([
                'loan_id' => $loan->id,
                'amount' => $amount,
                'payment_date' => $paymentDate,
                'notes' => "Installment #{$installment->installment_number} payment",
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Installment payment recorded successfully',
                'installment' => $installment->fresh(),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to record payment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get party history
     */
    public function getPartyHistory(Request $request)
    {
        $validated = $request->validate([
            'party_name' => 'required|string',
        ]);

        $partyName = $validated['party_name'];
        $user = Auth::user();

        $loans = Loan::where('user_id', $user->id)
                    ->where('party_name', 'LIKE', $partyName)
                    ->with(['payments', 'installments'])
                    ->orderBy('loan_date', 'desc')
                    ->get();

        $borrowed = $loans->where('loan_type', 'borrowed');
        $lent = $loans->where('loan_type', 'lent');
        
        $stats = [
            'party_name' => $partyName,
            'total_loans' => $loans->count(),
            'borrowed_count' => $borrowed->count(),
            'lent_count' => $lent->count(),
            'total_borrowed' => $borrowed->sum('principal_amount'),
            'total_lent' => $lent->sum('principal_amount'),
            'active_borrowed' => $borrowed->where('status', 'active')->sum('remaining_balance'),
            'active_lent' => $lent->where('status', 'active')->sum('remaining_balance'),
            'completed_count' => $loans->where('status', 'completed')->count(),
            'overdue_count' => $loans->filter(function($loan) {
                return $loan->isOverdue();
            })->count(),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'loans' => $loans,
        ]);
    }

    /**
 * Calculate total interest for a loan based on its settings
 */
private function calculateLoanInterest(Loan $loan): float
{
    if ($loan->interest_rate <= 0) {
        return 0.0;
    }

    // Determine the duration in days
    if ($loan->due_date) {
        // If due date is set, use fixed duration (loan_date to due_date)
        $loanDate = Carbon::parse($loan->loan_date)->startOfDay();
        $dueDate = Carbon::parse($loan->due_date)->startOfDay();
        $days = $dueDate->diffInDays($loanDate);
    } else {
        // If no due date, use actual duration (loan_date to today or completion)
        $loanDate = Carbon::parse($loan->loan_date)->startOfDay();
        $endDate = $loan->status === 'completed' && $loan->updated_at
            ? Carbon::parse($loan->updated_at)->startOfDay()
            : Carbon::today();
        $days = $endDate->diffInDays($loanDate);
    }

    $years = $days / 365.0;
    $principal = $loan->principal_amount;
    $rate = $loan->interest_rate / 100;

    // Calculate based on interest type
    if ($loan->interest_type === 'compound') {
        // Compound interest
        $n = match($loan->compound_frequency) {
            'monthly' => 12,
            'quarterly' => 4,
            'yearly' => 1,
            default => 12,
        };
        
        $amount = $principal * pow((1 + $rate / $n), $n * $years);
        return $amount - $principal;
    } else {
        // Simple interest
        if ($loan->interest_application === 'dynamic') {
            // Calculate on remaining balance
            return ($loan->remaining_balance * $rate * $years);
        } else {
            // Calculate on principal
            return ($principal * $rate * $years);
        }
    }
}

}