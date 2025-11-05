<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('animals')->insert([
            [
                'user_id' => 1,
                'name' => 'Luna',
                'species' => 'Kucing',
                'age' => 2,
                'description' => 'Kucing betina lucu dan jinak.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'name' => 'Buddy',
                'species' => 'Anjing',
                'age' => 3,
                'description' => 'Anjing Golden Retriever ramah.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'name' => 'Coco',
                'species' => 'Burung',
                'age' => 1,
                'description' => 'Burung kicau warna-warni.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
