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
        Schema::table('loans', function (Blueprint $table) {
            // Interest configuration
            $table->enum('interest_type', ['simple', 'compound'])->default('simple')->after('interest_rate');
            $table->enum('compound_frequency', ['monthly', 'quarterly', 'yearly'])->nullable()->after('interest_type');
            $table->enum('interest_application', ['fixed', 'dynamic'])->default('fixed')->after('compound_frequency');
            
            // Late fee configuration
            $table->decimal('late_fee_amount', 10, 2)->default(0)->after('interest_application');
            $table->enum('late_fee_type', ['fixed', 'percentage', 'daily'])->default('fixed')->after('late_fee_amount');
            
            // Installment configuration
            $table->boolean('has_installments')->default(false)->after('late_fee_type');
            $table->integer('installment_count')->nullable()->after('has_installments');
            $table->string('installment_frequency')->nullable()->after('installment_count'); // 'weekly', 'monthly', 'custom'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn([
                'interest_type',
                'compound_frequency',
                'interest_application',
                'late_fee_amount',
                'late_fee_type',
                'has_installments',
                'installment_count',
                'installment_frequency',
            ]);
        });
    }
};