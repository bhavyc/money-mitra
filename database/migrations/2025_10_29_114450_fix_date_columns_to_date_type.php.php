<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     
       public function up(): void
    {
        // ========== FIX LOANS TABLE ==========
        Schema::table('loans', function (Blueprint $table) {
            // Change loan_date to DATE type if it's not already
            $table->date('loan_date')->change();
            
            // Change due_date to DATE type if it's not already
            $table->date('due_date')->nullable()->change();
        });

        // ========== FIX LOAN_PAYMENTS TABLE ==========
        Schema::table('loan_payments', function (Blueprint $table) {
            // Change payment_date to DATE type if it's not already
            $table->date('payment_date')->change();
        });

        // ========== FIX LOAN_INSTALLMENTS TABLE ==========
        Schema::table('loan_installments', function (Blueprint $table) {
            // Change due_date to DATE type if it's not already
            $table->date('due_date')->change();
            
            // Change paid_date to DATE type if it's not already
            $table->date('paid_date')->nullable()->change();
        });

        // ========== FIX USERS TABLE ==========
        Schema::table('users', function (Blueprint $table) {
            // Change dob to DATE type if it's not already
            $table->date('dob')->nullable()->change();
        });

    }

    
    public function down(): void
    {
        // ========== REVERT LOANS TABLE ==========
        Schema::table('loans', function (Blueprint $table) {
            $table->dateTime('loan_date')->change();
            $table->dateTime('due_date')->nullable()->change();
        });

        // ========== REVERT LOAN_PAYMENTS TABLE ==========
        Schema::table('loan_payments', function (Blueprint $table) {
            $table->dateTime('payment_date')->change();
        });

        // ========== REVERT LOAN_INSTALLMENTS TABLE ==========
        Schema::table('loan_installments', function (Blueprint $table) {
            $table->dateTime('due_date')->change();
            $table->dateTime('paid_date')->nullable()->change();
        });

        // ========== REVERT USERS TABLE ==========
        Schema::table('users', function (Blueprint $table) {
            $table->dateTime('dob')->nullable()->change();
        });

    }
};
