<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        // Common fields
        'user_id',
        'investment_name',
        'type',
        'investment_date',
        'notes',
        
        // Stocks
        'stock_symbol',
        'number_of_shares',
        'purchase_price_per_share',
        'current_price_per_share',
        'broker_name',
        
        // Mutual Funds
        'fund_name',
        'fund_house',
        'folio_number',
        'is_sip',
        'number_of_units',
        'purchase_nav',
        'current_nav',
        'sip_amount',
        'sip_start_date',
        'sip_frequency',
        'sip_installments_completed',
        
        // Fixed Deposit
        'bank_name',
        'principal_amount',
        'interest_rate',
        'tenure_months',
        'maturity_date',
        'interest_payout_frequency',
        'fd_number',
        
        // Gold
        'gold_type',
        'weight_in_grams',
        'purchase_rate_per_gram',
        'current_rate_per_gram',
        'purity',
        'gold_form',
        'making_charges',
        'platform',
        'sgb_issue_date',
        
        // Real Estate
        'property_type',
        'property_subtype',
        'location',
        'area_value',
        'area_unit',
        'purchase_price',
        'registration_costs',
        'current_market_value',
        'has_loan',
        'loan_amount',
        'loan_interest_rate',
        'emi_amount',
        'loan_start_date',
        'loan_tenure_years',
        'is_rented',
        'monthly_rent',
        'property_registration_number',
        
        // PPF
        'ppf_account_number',
        'ppf_opening_date',
        'is_annual_contribution',
        'annual_contribution',
        'years_completed',
        'current_balance',
        'ppf_interest_rate',
        
        // NPS
        'pran_number',
        'nps_tier',
        'contribution_frequency',
        'contribution_amount',
        'number_of_contributions',
        'current_corpus_value',
        'equity_allocation',
        'corporate_bond_allocation',
        'government_securities_allocation',
        'pension_fund_manager',
        'date_of_birth',
        
        // Bonds
        'bond_type',
        'bond_issuer',
        'isin_code',
        'number_of_bonds',
        'face_value_per_bond',
        'purchase_price_per_bond',
        'coupon_rate',
        'interest_payment_frequency',
        'bond_maturity_date',
        'current_market_price_per_bond',
        'total_interest_received',
        'credit_rating',
        'is_tax_free',
        
        // Cryptocurrency
        'crypto_name',
        'crypto_symbol',
        'number_of_coins',
        'purchase_price_per_coin',
        'current_price_per_coin',
        'crypto_exchange',
        'wallet_address',
        'is_staking',
        'staking_apy',
        'staking_rewards',
        
        // Insurance
        'insurance_type',
        'insurance_company',
        'policy_number',
        'policy_term_years',
        'premium_frequency',
        'premium_amount',
        'total_premiums_paid',
        'sum_assured',
        'current_fund_value',
        'policy_start_date',
        'bonus_declared',
        
        // EPF
        'employer_name',
        'uan_number',
        'monthly_employee_contribution',
        'monthly_employer_contribution',
        'months_contributed',
        'epf_current_balance',
        'epf_interest_rate',
        
        // Recurring Deposit
        'rd_bank_name',
        'rd_account_number',
        'monthly_installment',
        'rd_tenure_months',
        'rd_interest_rate',
        'rd_start_date',
        'installments_paid',
        
        // Others
        'amount',
        'current_value',
    ];

    protected $casts = [
        // Dates
        'investment_date' => 'date',
        'sip_start_date' => 'date',
        'maturity_date' => 'date',
        'sgb_issue_date' => 'date',
        'loan_start_date' => 'date',
        'ppf_opening_date' => 'date',
        'date_of_birth' => 'date',
        'bond_maturity_date' => 'date',
        'policy_start_date' => 'date',
        'rd_start_date' => 'date',
        
        // Booleans
        'is_sip' => 'boolean',
        'has_loan' => 'boolean',
        'is_rented' => 'boolean',
        'is_annual_contribution' => 'boolean',
        'is_tax_free' => 'boolean',
        'is_staking' => 'boolean',
        
        // Integers
        'tenure_months' => 'integer',
        'sip_installments_completed' => 'integer',
        'loan_tenure_years' => 'integer',
        'years_completed' => 'integer',
        'number_of_contributions' => 'integer',
        'number_of_bonds' => 'integer',
        'policy_term_years' => 'integer',
        'months_contributed' => 'integer',
        'rd_tenure_months' => 'integer',
        'installments_paid' => 'integer',
        
        // Decimals
        'number_of_shares' => 'decimal:4',
        'purchase_price_per_share' => 'decimal:2',
        'current_price_per_share' => 'decimal:2',
        'number_of_units' => 'decimal:4',
        'purchase_nav' => 'decimal:2',
        'current_nav' => 'decimal:2',
        'sip_amount' => 'decimal:2',
        'principal_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'weight_in_grams' => 'decimal:3',
        'purchase_rate_per_gram' => 'decimal:2',
        'current_rate_per_gram' => 'decimal:2',
        'making_charges' => 'decimal:2',
        'area_value' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'registration_costs' => 'decimal:2',
        'current_market_value' => 'decimal:2',
        'loan_amount' => 'decimal:2',
        'loan_interest_rate' => 'decimal:2',
        'emi_amount' => 'decimal:2',
        'monthly_rent' => 'decimal:2',
        'annual_contribution' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'ppf_interest_rate' => 'decimal:2',
        'contribution_amount' => 'decimal:2',
        'current_corpus_value' => 'decimal:2',
        'equity_allocation' => 'decimal:2',
        'corporate_bond_allocation' => 'decimal:2',
        'government_securities_allocation' => 'decimal:2',
        'face_value_per_bond' => 'decimal:2',
        'purchase_price_per_bond' => 'decimal:2',
        'coupon_rate' => 'decimal:2',
        'current_market_price_per_bond' => 'decimal:2',
        'total_interest_received' => 'decimal:2',
        'number_of_coins' => 'decimal:8',
        'purchase_price_per_coin' => 'decimal:2',
        'current_price_per_coin' => 'decimal:2',
        'staking_apy' => 'decimal:2',
        'staking_rewards' => 'decimal:2',
        'premium_amount' => 'decimal:2',
        'total_premiums_paid' => 'decimal:2',
        'sum_assured' => 'decimal:2',
        'current_fund_value' => 'decimal:2',
        'bonus_declared' => 'decimal:2',
        'monthly_employee_contribution' => 'decimal:2',
        'monthly_employer_contribution' => 'decimal:2',
        'epf_current_balance' => 'decimal:2',
        'epf_interest_rate' => 'decimal:2',
        'monthly_installment' => 'decimal:2',
        'rd_interest_rate' => 'decimal:2',
        'amount' => 'decimal:2',
        'current_value' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}