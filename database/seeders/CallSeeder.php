<?php

namespace Database\Seeders;

use App\Models\Call;
use App\Models\MentorSession;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Берём любую сессию
        $session = MentorSession::first();

        if (!$session) {
            return;
        }

        Call::create([
            'mentor_session_id' => $session->id,
            'jitsi_room' => 'free-' . uniqid(),
            'started_at' => now(),
            'ended_at' => now()->addMinutes(30),
        ]);
    }
}
