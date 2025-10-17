<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // First, set a default value for any existing NULL categories
        DB::table('groups')->whereNull('category')->update(['category' => 'expense']);
        
        // Now modify the column to be an ENUM
        DB::statement("ALTER TABLE `groups` MODIFY COLUMN `category` ENUM('expense', 'income', 'loans', 'investment') NOT NULL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE `groups` MODIFY COLUMN `category` VARCHAR(255)");
    }
};