<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->decimal('late_fee_paid', 10, 2)->default(0)->after('late_fee_type');
        });
    }

    public function down()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('late_fee_paid');
        });
    }
};
