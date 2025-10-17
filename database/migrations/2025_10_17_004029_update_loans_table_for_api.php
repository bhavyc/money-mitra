<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // 1. Add loan_type column
            $table->enum('loan_type', ['borrowed', 'lent'])->after('user_id');

            // 2. Rename lender_name to party_name for clarity
            $table->renameColumn('lender_name', 'party_name');

            // 3. Rename amount to principal_amount
            $table->renameColumn('amount', 'principal_amount');

            // 4. Rename start_date to loan_date
            $table->renameColumn('start_date', 'loan_date');

            // 5. Add remaining_balance
            $table->decimal('remaining_balance', 10, 2)->after('principal_amount');
            
            // 6. Make status an ENUM with a default value
            $table->enum('status', ['active', 'completed'])->default('active')->change();
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('loan_type');
            $table->renameColumn('party_name', 'lender_name');
            $table->renameColumn('principal_amount', 'amount');
            $table->renameColumn('loan_date', 'start_date');
            $table->dropColumn('remaining_balance');
            $table->string('status')->change(); // Revert status column type
        });
    }
};