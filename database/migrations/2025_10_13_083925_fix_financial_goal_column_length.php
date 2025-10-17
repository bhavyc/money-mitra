<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Change the column to allow longer strings
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `financial_goal` VARCHAR(255) NULL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `financial_goal` VARCHAR(50) NULL");
    }
};