<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lesson::create([
            'course_id' => 1,
            'title' => 'Free Trial — Laravel',
            'type' => 'trial',
            'scheduled_at' => now()->addHour(),
            'jitsi_room' => 'trial-laravel'
        ]);

        Lesson::create([
            'course_id' => 1,
            'title' => 'Week 1 — Auth System',
            'type' => 'paid',
            'scheduled_at' => now()->addDay(),
            'jitsi_room' => 'laravel-week1'
        ]);
    }
}
