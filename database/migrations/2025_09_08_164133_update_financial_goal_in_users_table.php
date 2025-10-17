<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop old decimal column
            $table->dropColumn('financial_goal');
        });

        Schema::table('users', function (Blueprint $table) {
            // Add enum column instead
            $table->enum('financial_goal', [
                'general_savings',
                'payoff_debt',
                'invest',
                'vacation',
                'large_purchase'
            ])->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('financial_goal');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('financial_goal', 15, 2)->nullable();
        });
    }
};
