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
            ->orderBy('investment_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'investments' => $investments
        ]);
    }

    /**
     * Store a newly created investment.
     */
    public function store(Request $request)
    {
        // Base validation rules (common for all types)
        $rules = [
            'investment_name' => 'required|string|max:255',
            'type' => ['required', Rule::in([
                'stocks', 'mutualFund', 'fixedDeposit', 'gold', 'realEstate',
                'ppf', 'nps', 'bonds', 'cryptocurrency', 'insurance', 
                'epf', 'recurringDeposit', 'others'
            ])],
            'investment_date' => 'required|date',
            'notes' => 'nullable|string',
        ];

        // Type-specific validation rules
        switch ($request->type) {
            case 'stocks':
                $rules = array_merge($rules, [
                    'stock_symbol' => 'required|string|max:20',
                    'number_of_shares' => 'required|numeric|min:0',
                    'purchase_price_per_share' => 'required|numeric|min:0',
                    'current_price_per_share' => 'nullable|numeric|min:0',
                    'broker_name' => 'nullable|string|max:255',
                ]);
                break;

            case 'mutualFund':
                $rules = array_merge($rules, [
                    'fund_name' => 'required|string|max:255',
                    'fund_house' => 'nullable|string|max:255',
                    'folio_number' => 'nullable|string|max:50',
                    'is_sip' => 'boolean',
                    'number_of_units' => 'nullable|numeric|min:0',
                    'purchase_nav' => 'nullable|numeric|min:0',
                    'current_nav' => 'nullable|numeric|min:0',
                    'sip_amount' => 'nullable|numeric|min:0',
                    'sip_start_date' => 'nullable|date',
                    'sip_frequency' => 'nullable|string',
                    'sip_installments_completed' => 'nullable|integer|min:0',
                ]);
                break;

            case 'fixedDeposit':
                $rules = array_merge($rules, [
                    'bank_name' => 'required|string|max:255',
                    'principal_amount' => 'required|numeric|min:0',
                    'interest_rate' => 'required|numeric|min:0',
                    'tenure_months' => 'required|integer|min:1',
                    'maturity_date' => 'nullable|date',
                    'interest_payout_frequency' => 'nullable|string',
                    'fd_number' => 'nullable|string|max:50',
                ]);
                break;

            case 'gold':
                $rules = array_merge($rules, [
                    'gold_type' => 'required|string',
                    'weight_in_grams' => 'required|numeric|min:0',
                    'purchase_rate_per_gram' => 'required|numeric|min:0',
                    'current_rate_per_gram' => 'nullable|numeric|min:0',
                    'purity' => 'nullable|string',
                    'gold_form' => 'nullable|string',
                    'making_charges' => 'nullable|numeric|min:0',
                    'platform' => 'nullable|string',
                    'sgb_issue_date' => 'nullable|date',
                ]);
                break;

            case 'realEstate':
                $rules = array_merge($rules, [
                    'property_type' => 'required|string',
                    'property_subtype' => 'nullable|string',
                    'location' => 'nullable|string',
                    'area_value' => 'nullable|numeric|min:0',
                    'area_unit' => 'nullable|string',
                    'purchase_price' => 'nullable|numeric|min:0',
                    'registration_costs' => 'nullable|numeric|min:0',
                    'current_market_value' => 'nullable|numeric|min:0',
                    'has_loan' => 'boolean',
                    'loan_amount' => 'nullable|numeric|min:0',
                    'loan_interest_rate' => 'nullable|numeric|min:0',
                    'emi_amount' => 'nullable|numeric|min:0',
                    'loan_start_date' => 'nullable|date',
                    'loan_tenure_years' => 'nullable|integer|min:1',
                    'is_rented' => 'boolean',
                    'monthly_rent' => 'nullable|numeric|min:0',
                    'property_registration_number' => 'nullable|string',
                ]);
                break;

            case 'ppf':
                $rules = array_merge($rules, [
                    'bank_name' => 'required|string|max:255',
                    'ppf_account_number' => 'nullable|string|max:50',
                    'ppf_opening_date' => 'nullable|date',
                    'is_annual_contribution' => 'boolean',
                    'annual_contribution' => 'nullable|numeric|min:0',
                    'years_completed' => 'nullable|integer|min:0',
                    'current_balance' => 'nullable|numeric|min:0',
                    'ppf_interest_rate' => 'nullable|numeric|min:0',
                ]);
                break;

            case 'nps':
                $rules = array_merge($rules, [
                    'pran_number' => 'required|string|max:12',
                    'nps_tier' => 'nullable|string',
                    'contribution_frequency' => 'nullable|string',
                    'contribution_amount' => 'nullable|numeric|min:0',
                    'number_of_contributions' => 'nullable|integer|min:0',
                    'current_corpus_value' => 'nullable|numeric|min:0',
                    'equity_allocation' => 'nullable|numeric|min:0|max:100',
                    'corporate_bond_allocation' => 'nullable|numeric|min:0|max:100',
                    'government_securities_allocation' => 'nullable|numeric|min:0|max:100',
                    'pension_fund_manager' => 'nullable|string',
                    'date_of_birth' => 'nullable|date',
                ]);
                break;

            case 'bonds':
                $rules = array_merge($rules, [
                    'bond_type' => 'required|string',
                    'bond_issuer' => 'required|string|max:255',
                    'isin_code' => 'nullable|string|max:20',
                    'number_of_bonds' => 'nullable|integer|min:0',
                    'face_value_per_bond' => 'nullable|numeric|min:0',
                    'purchase_price_per_bond' => 'nullable|numeric|min:0',
                    'coupon_rate' => 'nullable|numeric|min:0',
                    'interest_payment_frequency' => 'nullable|string',
                    'bond_maturity_date' => 'nullable|date',
                    'current_market_price_per_bond' => 'nullable|numeric|min:0',
                    'total_interest_received' => 'nullable|numeric|min:0',
                    'credit_rating' => 'nullable|string',
                    'is_tax_free' => 'boolean',
                ]);
                break;

            case 'cryptocurrency':
                $rules = array_merge($rules, [
                    'crypto_name' => 'required|string|max:100',
                    'crypto_symbol' => 'required|string|max:10',
                    'number_of_coins' => 'required|numeric|min:0',
                    'purchase_price_per_coin' => 'required|numeric|min:0',
                    'current_price_per_coin' => 'nullable|numeric|min:0',
                    'crypto_exchange' => 'nullable|string',
                    'wallet_address' => 'nullable|string',
                    'is_staking' => 'boolean',
                    'staking_apy' => 'nullable|numeric|min:0',
                    'staking_rewards' => 'nullable|numeric|min:0',
                ]);
                break;

            case 'insurance':
                $rules = array_merge($rules, [
                    'insurance_type' => 'required|string',
                    'insurance_company' => 'required|string|max:255',
                    'policy_number' => 'nullable|string|max:50',
                    'policy_term_years' => 'nullable|integer|min:1',
                    'premium_frequency' => 'nullable|string',
                    'premium_amount' => 'nullable|numeric|min:0',
                    'total_premiums_paid' => 'nullable|numeric|min:0',
                    'sum_assured' => 'nullable|numeric|min:0',
                    'current_fund_value' => 'nullable|numeric|min:0',
                    'policy_start_date' => 'nullable|date',
                    'bonus_declared' => 'nullable|numeric|min:0',
                ]);
                break;

            case 'epf':
                $rules = array_merge($rules, [
                    'employer_name' => 'required|string|max:255',
                    'uan_number' => 'nullable|string|max:12',
                    'monthly_employee_contribution' => 'nullable|numeric|min:0',
                    'monthly_employer_contribution' => 'nullable|numeric|min:0',
                    'months_contributed' => 'nullable|integer|min:0',
                    'epf_current_balance' => 'nullable|numeric|min:0',
                    'epf_interest_rate' => 'nullable|numeric|min:0',
                ]);
                break;

            case 'recurringDeposit':
                $rules = array_merge($rules, [
                    'rd_bank_name' => 'required|string|max:255',
                    'rd_account_number' => 'nullable|string|max:50',
                    'monthly_installment' => 'required|numeric|min:0',
                    'rd_tenure_months' => 'required|integer|min:1',
                    'rd_interest_rate' => 'nullable|numeric|min:0',
                    'rd_start_date' => 'nullable|date',
                    'installments_paid' => 'nullable|integer|min:0',
                ]);
                break;

            case 'others':
                $rules = array_merge($rules, [
                    'amount' => 'required|numeric|min:0',
                    'current_value' => 'nullable|numeric|min:0',
                ]);
                break;
        }

        $validated = $request->validate($rules);

        $investment = Investment::create(array_merge($validated, [
            'user_id' => Auth::id()
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Investment created successfully',
            'investment' => $investment
        ], 201);
    }

    /**
     * Show a single investment.
     */
    public function show(Investment $investment)
    {
        if ($investment->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'investment' => $investment
        ]);
    }

    /**
     * Update an existing investment.
     */
    public function update(Request $request, Investment $investment)
    {
        if ($investment->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Allow partial updates - all fields are optional
        $rules = [
            'investment_name' => 'sometimes|string|max:255',
            'investment_date' => 'sometimes|date',
            'notes' => 'nullable|string',
        ];

        // Add type-specific rules dynamically based on what's being updated
        // For simplicity, we'll allow any field to be updated without strict type checking
        // You can add the same type-specific validation as in store() if needed

        $validated = $request->validate($rules);

        // Allow updating any field that exists in fillable
        $updateData = $request->only($investment->getFillable());
        
        $investment->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Investment updated successfully',
            'investment' => $investment->fresh()
        ]);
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

        return response()->json([
            'success' => true,
            'message' => 'Investment deleted successfully'
        ], 200);
    }
}