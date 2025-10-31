<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Question;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Question::insert([
            ['question_text' => 'What is your favorite programming language?', 'created_at' => now(), 'updated_at' => now()],
            ['question_text' => 'How many hours do you code per week?', 'created_at' => now(), 'updated_at' => now()],
            ['question_text' => 'Which platforms do you deploy to most often?', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
