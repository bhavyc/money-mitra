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
        Schema::create('savings_contributions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('goal_id');
        $table->unsignedBigInteger('user_id');
        $table->decimal('amount', 12, 2);
        $table->date('date');
        $table->text('note')->nullable();
        $table->timestamps();

        $table->foreign('goal_id')->references('id')->on('savings')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('savings_contributions');
    }
};
