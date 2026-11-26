<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\TutorialVideo;
use App\Models\User;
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
        if (app()->environment('production')) {
            throw new \RuntimeException('The sample database seeder must not be run in production. Create an administrator with php artisan lms:create-admin.');
        }

        $this->createOrUpdateUser('Administrator', 'admin@example.com', 'admin');
        $this->createOrUpdateUser('Instructor User', 'instructor@example.com', 'instructor');
        $this->createOrUpdateUser('Student User', 'student@example.com', 'student');

        $instructor = User::where('email', 'instructor@example.com')->firstOrFail();

        TutorialVideo::firstOrCreate(
            ['youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'],
            [
                'user_id' => $instructor->id,
                'title' => 'Introduction to Bar Tools',
                'duration_minutes' => 12,
                'description' => 'Learn the essential tools used behind the bar.',
            ]
        );

        Quiz::firstOrCreate(
            ['title' => 'Safety and Equipment Quiz'],
            [
                'user_id' => $instructor->id,
                'module' => 'm1',
                'duration_minutes' => 15,
                'passing_score' => 70,
                'question_type' => 'mcq',
                'question_text' => 'Which item is essential for safe bar service?',
            ]
        );
    }

    protected function createOrUpdateUser(string $name, string $email, string $role): void
    {
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->forceFill([
                'name' => $name,
                'role' => $role,
            ])->save();

            return;
        }

        User::factory()->create([
            'name' => $name,
            'email' => $email,
            'role' => $role,
        ]);
    }
}
