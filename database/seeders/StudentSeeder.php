<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $class = SchoolClass::where('name', 'PPLG XI-1')->first() ?? SchoolClass::first();
        $admin = User::where('role', 'pembina')->first();

        $user = User::updateOrCreate(
            ['username' => 'mohkhanapi'],
            [
                'name' => 'Moh. Khanapi',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'class_id' => $class->id,
            ]
        );

        User::updateOrCreate(
            ['username' => 'siswa'],
            [
                'name' => 'Siswa JoyLish',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'class_id' => $class->id,
            ]
        );

        if ($admin && Challenge::count() === 0) {
            $c1 = Challenge::create([
                'created_by' => $admin->id,
                'title' => 'My Favorite Place',
                'instruction' => 'Describe your favorite place in English (minimum 100 words).',
            ]);

            $c2 = Challenge::create([
                'created_by' => $admin->id,
                'title' => 'A Memorable Holiday',
                'instruction' => 'Write about a memorable holiday you had with friends or family.',
            ]);

            $c3 = Challenge::create([
                'created_by' => $admin->id,
                'title' => 'My Future Career',
                'instruction' => 'Explain what career you want in the tech industry and why.',
            ]);

            Submission::create([
                'challenge_id' => $c1->id,
                'user_id' => $user->id,
                'reviewed_by' => $admin->id,
                'status' => 'selesai',
                'content_text' => 'My favorite place is Bandung because of the cool weather and creative vibe.',
                'teacher_score' => 88,
                'teacher_comment' => 'Great vocabulary and sentence structure!',
            ]);

            Submission::create([
                'challenge_id' => $c2->id,
                'user_id' => $user->id,
                'reviewed_by' => $admin->id,
                'status' => 'selesai',
                'content_text' => 'Last year my family went on a trip to Yogyakarta...',
                'teacher_score' => 92,
                'teacher_comment' => 'Excellent tenses and narrative flow.',
            ]);

            Submission::create([
                'challenge_id' => $c3->id,
                'user_id' => $user->id,
                'status' => 'menunggu',
                'content_text' => 'I aspire to be a Senior Software Engineer specializing in scalable web systems...',
            ]);
        }

        foreach (Material::take(5)->get() as $m) {
            MaterialProgress::firstOrCreate(
                ['user_id' => $user->id, 'material_id' => $m->id],
                ['completed_at' => now()]
            );
        }

        foreach (Quiz::take(3)->get() as $idx => $q) {
            QuizAttempt::firstOrCreate(
                ['quiz_id' => $q->id, 'user_id' => $user->id],
                [
                    'score' => 85 + ($idx * 3),
                    'submitted_at' => now()->subDays(3 - $idx),
                ]
            );
        }
    }
}
