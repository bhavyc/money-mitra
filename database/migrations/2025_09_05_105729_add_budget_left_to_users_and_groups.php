<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->decimal('budget_left', 12, 2)->default(0)->after('personal_budget');
    });

    Schema::table('groups', function (Blueprint $table) {
        $table->decimal('budget_left', 12, 2)->default(0)->after('budget');
    });
}


public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('budget_left');
    });

    Schema::table('groups', function (Blueprint $table) {
        $table->dropColumn('budget_left');
    });
}   

};
