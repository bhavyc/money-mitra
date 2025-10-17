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
        Schema::table('savings', function (Blueprint $table) {
            // Add new columns after existing ones
            $table->string('category', 50)->default('other')->after('target_month');
            $table->decimal('starting_amount', 10, 2)->default(0.00)->after('category');
            $table->string('contribution_frequency', 20)->default('monthly')->after('starting_amount');
            $table->string('priority', 10)->default('medium')->after('contribution_frequency');
            $table->boolean('reminder_enabled')->default(false)->after('priority');
            $table->integer('reminder_day')->nullable()->after('reminder_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('savings', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'starting_amount',
                'contribution_frequency',
                'priority',
                'reminder_enabled',
                'reminder_day'
            ]);
        });
    }
};