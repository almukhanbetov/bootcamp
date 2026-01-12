<?php

namespace Database\Seeders;

use App\Models\MentorSlot;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MentorSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mentors = User::where('role','mentor')->get();

        foreach ($mentors as $mentor) {
            $start = Carbon::today()->setHour(18);

            for ($i=0; $i<6; $i++) {
                MentorSlot::create([
                    'mentor_id' => $mentor->id,
                    'starts_at' => $start->copy()->addMinutes($i*30),
                    'ends_at'   => $start->copy()->addMinutes(($i+1)*30),
                    'price'     => rand(3000, 8000),
                    'is_booked' => false
                ]);
            }
        }
    }
}
