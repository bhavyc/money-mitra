<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User seeder (agar aapke paas hai to)
        // \App\Models\User::factory(10)->create();

        // Apne naye seeders ko yahan call karein
        $this->call([
            MasterDataSeeder::class,
            

            
            // Yahan aap baaki seeders bhi add kar sakte hain
        ]);
    }
}