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
        Schema::create('admob_reports', function (Blueprint $table) {
            
               $table->id();
        $table->unsignedBigInteger('user_id')->nullable(); // optional agar user-specific ho
        $table->bigInteger('impressions')->default(0);
        $table->bigInteger('clicks')->default(0);
        $table->decimal('estimated_earnings', 10, 2)->default(0.00);
        $table->date('report_date'); 
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admob_reports');
    }
};
