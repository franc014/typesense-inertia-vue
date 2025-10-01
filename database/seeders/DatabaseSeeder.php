<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        /* User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]); */


        Course::factory()->create([
            'name' => 'How to make a website',
            'description' => 'Learn how to make a website',
        ]);

        Course::factory()->create([
            'name' => 'Guitar lessons for dummies',
            'description' => 'Learn how to play guitar',
        ]);

        Course::factory()->create([
            'name' => 'Build a house from scratch',
            'description' => 'Build a house from scratch in 10 days',
        ]);

    }
}
