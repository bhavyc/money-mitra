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
        Schema::create('savings', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');  
        $table->string('goal_name');
        $table->decimal('target_amount', 12, 2);
        $table->decimal('current_amount', 12, 2)->default(0);
        $table->string('target_month'); // example: "2025-12"
        $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('savings');
    }
};
