<?php

namespace Database\Seeders;

use App\Models\MentorSession;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MentorSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mentors = User::where('role', 'mentor')->get();

        foreach ($mentors as $mentor) {

            // Сегодня и завтра
            for ($day = 0; $day < 2; $day++) {

                $date = Carbon::today()->addDays($day);

                // Слоты каждые 60 минут с 10:00 до 18:00
                for ($hour = 10; $hour <= 18; $hour++) {

                    MentorSession::create([
                        'mentor_id' => $mentor->id,
                        'type' => 'paid',
                        'status' => 'open',
                        'price' => rand(5000, 15000),
                        'starts_at' => $date->copy()->setTime($hour, 0),
                        'ended_at' => $date->copy()->setTime($hour + 1, 0),
                    ]);
                }
            }
        }    
    }
}
