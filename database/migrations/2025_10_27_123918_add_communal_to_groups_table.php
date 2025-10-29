<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            // ✅ ADD THIS LINE
            $table->boolean('is_communal')->default(false)->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            // ✅ ADD THIS LINE (for rollbacks)
            $table->dropColumn('is_communal');
        });
    }
};