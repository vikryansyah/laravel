<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdoptionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('adoptions')->insert([
            [
                'user_id' => 2, // Sarah mengadopsi hewan dari user lain
                'pet_id' => 1,  // Luna
                'adoption_date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3, // Rizky mengadopsi hewan dari user lain
                'pet_id' => 2,  // Buddy
                'adoption_date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
