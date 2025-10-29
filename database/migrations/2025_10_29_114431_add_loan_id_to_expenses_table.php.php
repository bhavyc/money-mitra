<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // Add the new column after 'notes'
            $table->foreignId('loan_id')->nullable()->after('notes')->constrained('loans')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // First, drop the foreign key constraint, then the column
            $table->dropForeign(['loan_id']);
            $table->dropColumn('loan_id');
        });
    }
};
