<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // ===== COMMON FIELDS =====
            $table->string('investment_name');
            $table->enum('type', [
                'stocks', 'mutualFund', 'fixedDeposit', 'gold', 'realEstate',
                'ppf', 'nps', 'bonds', 'cryptocurrency', 'insurance', 'epf',
                'recurringDeposit', 'others'
            ])->default('others');
            $table->date('investment_date');
            $table->text('notes')->nullable();

            // ===== STOCKS =====
            $table->string('stock_symbol', 20)->nullable();
            $table->decimal('number_of_shares', 12, 4)->nullable();
            $table->decimal('purchase_price_per_share', 12, 2)->nullable();
            $table->decimal('current_price_per_share', 12, 2)->nullable();
            $table->string('broker_name')->nullable();

            // ===== MUTUAL FUNDS =====
            $table->string('fund_name')->nullable();
            $table->string('fund_house')->nullable();
            $table->string('folio_number', 50)->nullable();
            $table->boolean('is_sip')->default(false);
            $table->decimal('number_of_units', 12, 4)->nullable();
            $table->decimal('purchase_nav', 12, 2)->nullable();
            $table->decimal('current_nav', 12, 2)->nullable();
            $table->decimal('sip_amount', 12, 2)->nullable();
            $table->date('sip_start_date')->nullable();
            $table->string('sip_frequency', 20)->nullable();
            $table->integer('sip_installments_completed')->nullable();

            // ===== FIXED DEPOSIT =====
            $table->string('bank_name')->nullable();
            $table->decimal('principal_amount', 15, 2)->nullable();
            $table->decimal('interest_rate', 5, 2)->nullable();
            $table->integer('tenure_months')->nullable();
            $table->date('maturity_date')->nullable();
            $table->string('interest_payout_frequency', 20)->nullable();
            $table->string('fd_number', 50)->nullable();

            // ===== GOLD =====
            $table->string('gold_type', 20)->nullable(); // physical, digital, sgb, etf
            $table->decimal('weight_in_grams', 10, 3)->nullable();
            $table->decimal('purchase_rate_per_gram', 10, 2)->nullable();
            $table->decimal('current_rate_per_gram', 10, 2)->nullable();
            $table->string('purity', 10)->nullable();
            $table->string('gold_form', 20)->nullable(); // Coins, Jewelry, Bars
            $table->decimal('making_charges', 10, 2)->nullable();
            $table->string('platform')->nullable();
            $table->date('sgb_issue_date')->nullable();

            // ===== REAL ESTATE =====
            $table->string('property_type', 20)->nullable();
            $table->string('property_subtype')->nullable();
            $table->string('location')->nullable();
            $table->decimal('area_value', 12, 2)->nullable();
            $table->string('area_unit', 20)->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->decimal('registration_costs', 12, 2)->nullable();
            $table->decimal('current_market_value', 15, 2)->nullable();
            $table->boolean('has_loan')->default(false);
            $table->decimal('loan_amount', 15, 2)->nullable();
            $table->decimal('loan_interest_rate', 5, 2)->nullable();
            $table->decimal('emi_amount', 12, 2)->nullable();
            $table->date('loan_start_date')->nullable();
            $table->integer('loan_tenure_years')->nullable();
            $table->boolean('is_rented')->default(false);
            $table->decimal('monthly_rent', 12, 2)->nullable();
            $table->string('property_registration_number')->nullable();

            // ===== PPF =====
            $table->string('ppf_account_number', 50)->nullable();
            $table->date('ppf_opening_date')->nullable();
            $table->boolean('is_annual_contribution')->default(true);
            $table->decimal('annual_contribution', 12, 2)->nullable();
            $table->integer('years_completed')->nullable();
            $table->decimal('current_balance', 15, 2)->nullable();
            $table->decimal('ppf_interest_rate', 5, 2)->nullable();

            // ===== NPS =====
            $table->string('pran_number', 12)->nullable();
            $table->string('nps_tier', 10)->nullable();
            $table->string('contribution_frequency', 20)->nullable();
            $table->decimal('contribution_amount', 12, 2)->nullable();
            $table->integer('number_of_contributions')->nullable();
            $table->decimal('current_corpus_value', 15, 2)->nullable();
            $table->decimal('equity_allocation', 5, 2)->nullable();
            $table->decimal('corporate_bond_allocation', 5, 2)->nullable();
            $table->decimal('government_securities_allocation', 5, 2)->nullable();
            $table->string('pension_fund_manager')->nullable();
            $table->date('date_of_birth')->nullable();

            // ===== BONDS =====
            $table->string('bond_type', 20)->nullable();
            $table->string('bond_issuer')->nullable();
            $table->string('isin_code', 20)->nullable();
            $table->integer('number_of_bonds')->nullable();
            $table->decimal('face_value_per_bond', 12, 2)->nullable();
            $table->decimal('purchase_price_per_bond', 12, 2)->nullable();
            $table->decimal('coupon_rate', 5, 2)->nullable();
            $table->string('interest_payment_frequency', 20)->nullable();
            $table->date('bond_maturity_date')->nullable();
            $table->decimal('current_market_price_per_bond', 12, 2)->nullable();
            $table->decimal('total_interest_received', 12, 2)->nullable();
            $table->string('credit_rating', 10)->nullable();
            $table->boolean('is_tax_free')->default(false);

            // ===== CRYPTOCURRENCY =====
            $table->string('crypto_name', 100)->nullable();
            $table->string('crypto_symbol', 10)->nullable();
            $table->decimal('number_of_coins', 20, 8)->nullable();
            $table->decimal('purchase_price_per_coin', 15, 2)->nullable();
            $table->decimal('current_price_per_coin', 15, 2)->nullable();
            $table->string('crypto_exchange')->nullable();
            $table->string('wallet_address')->nullable();
            $table->boolean('is_staking')->default(false);
            $table->decimal('staking_apy', 5, 2)->nullable();
            $table->decimal('staking_rewards', 12, 2)->nullable();

            // ===== INSURANCE =====
            $table->string('insurance_type', 20)->nullable();
            $table->string('insurance_company')->nullable();
            $table->string('policy_number', 50)->nullable();
            $table->integer('policy_term_years')->nullable();
            $table->string('premium_frequency', 20)->nullable();
            $table->decimal('premium_amount', 12, 2)->nullable();
            $table->decimal('total_premiums_paid', 15, 2)->nullable();
            $table->decimal('sum_assured', 15, 2)->nullable();
            $table->decimal('current_fund_value', 15, 2)->nullable();
            $table->date('policy_start_date')->nullable();
            $table->decimal('bonus_declared', 12, 2)->nullable();

            // ===== EPF =====
            $table->string('employer_name')->nullable();
            $table->string('uan_number', 12)->nullable();
            $table->decimal('monthly_employee_contribution', 12, 2)->nullable();
            $table->decimal('monthly_employer_contribution', 12, 2)->nullable();
            $table->integer('months_contributed')->nullable();
            $table->decimal('epf_current_balance', 15, 2)->nullable();
            $table->decimal('epf_interest_rate', 5, 2)->nullable();

            // ===== RECURRING DEPOSIT =====
            $table->string('rd_bank_name')->nullable();
            $table->string('rd_account_number', 50)->nullable();
            $table->decimal('monthly_installment', 12, 2)->nullable();
            $table->integer('rd_tenure_months')->nullable();
            $table->decimal('rd_interest_rate', 5, 2)->nullable();
            $table->date('rd_start_date')->nullable();
            $table->integer('installments_paid')->nullable();

            // ===== OTHERS =====
            $table->decimal('amount', 15, 2)->nullable();
            $table->decimal('current_value', 15, 2)->nullable();

            $table->timestamps();

            // Indexes for performance
            $table->index('user_id');
            $table->index('type');
            $table->index('investment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
