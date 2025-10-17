<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('savings_contributions', function (Blueprint $table) {
            // Change from datetime to date
            $table->date('date')->change();
        });
    }

    public function down()
    {
        Schema::table('savings_contributions', function (Blueprint $table) {
            $table->dateTime('date')->change();
        });
    }
};