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
            $table->decimal('settled_interest', 10, 2)->default(0)->after('late_fee_paid');
            $table->decimal('settled_late_fee', 10, 2)->default(0)->after('settled_interest');
            $table->timestamp('settled_at')->nullable()->after('settled_late_fee');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['settled_interest', 'settled_late_fee', 'settled_at']);
        });
    }
};
