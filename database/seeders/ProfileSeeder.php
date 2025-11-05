<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('profiles')->insert([
            [
                'user_id' => 1,
                'address' => 'Jl. Merpati No. 12, Jakarta',
                'phone_number' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'address' => 'Jl. Kenanga No. 45, Bandung',
                'phone_number' => '081298765432',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'address' => 'Jl. Mawar No. 78, Surabaya',
                'phone_number' => '082112345678',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
