<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Authors;

class AuthorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Authors::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'bio' => 'A passionate writer about technology.',
        ]);

        Authors::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'bio' => 'An expert in web development.',
        ]);
    }
}
