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
        Schema::table('users', function (Blueprint $table) {
            // Drop the old, now-redundant columns.
            $table->dropColumn([
                'personal_budget',
                'budget_left',
                'personal_carry_forward_balance',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     * This is good practice to make the migration reversible.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add the columns back if we ever need to roll back this migration.
            $table->decimal('personal_budget', 10, 2)->nullable()->after('phone_number');
            $table->decimal('budget_left', 10, 2)->nullable()->after('personal_budget');
            $table->decimal('personal_carry_forward_balance', 10, 2)->nullable()->after('budget_left');
        });
    }
};