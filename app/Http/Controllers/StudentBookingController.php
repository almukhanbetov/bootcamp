<?php

namespace App\Http\Controllers;

use App\Models\MentorSlot;
use App\Models\MentorSession;
use Illuminate\Support\Str;

class StudentBookingController extends Controller
{
    public function show($mentorId)
    {
        $slots = MentorSlot::where('mentor_id', $mentorId)
            ->where('is_booked', false)
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->get();

        return view('booking.slots', compact('slots'));
    }

    public function book(MentorSlot $slot)
    {
        abort_if($slot->is_booked, 403);

        // создаём сессию
        $session = MentorSession::create([
            'mentor_id' => $slot->mentor_id,
            'student_id' => auth()->id(),
            'slot_id' => $slot->id,
            'type' => 'paid',
            'status' => 'booked',
            'price' => $slot->price,
            'starts_at' => $slot->starts_at,
            'ended_at' => $slot->ends_at,
        ]);

        // блокируем слот
        $slot->update(['is_booked' => true]);

        return redirect()->route('payment.checkout', $session);
    }
}
