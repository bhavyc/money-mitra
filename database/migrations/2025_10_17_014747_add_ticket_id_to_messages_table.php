<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // Add the new column, make it nullable for any old messages that might exist
            $table->foreignId('support_ticket_id')->nullable()->constrained('support_tickets')->onDelete('cascade')->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['support_ticket_id']);
            $table->dropColumn('support_ticket_id');
        });
    }
};