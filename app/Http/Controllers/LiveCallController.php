<?php

namespace App\Http\Controllers;
use App\Models\Call;
use App\Models\Lesson;
use App\Models\MentorSession;
use App\Models\MentorSlot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class LiveCallController extends Controller
{
    public function index()
    {
        $mentors = User::where('role', 'mentor')->where('is_online', true)->get();
         $slots = MentorSlot::where('starts_at', '>=', now())
        ->where('is_booked', false)
        ->orderBy('starts_at')
        ->with('mentor')
        ->get();

        // $trials = Lesson::whereDate('scheduled_at', now())->get();

        return view('live-calls.index', compact('mentors', 'slots'));
    }
    public function room(Call $call)
    {
        if (!$call->started_at) {
            $call->update(['started_at' => now()]);
        }
        return view('live-calls.room', compact('call'));
    }
    public function startFreeCall(User $mentor)
    {
        $room = 'free-' . Str::uuid();

        $session = MentorSession::create([
            'mentor_id' => $mentor->id,
            'student_id' => auth()->id(),
            'type' => 'free',
            'status' => 'active',
            'price' => 0,
            'starts_at' => now(),
            'ended_at' => now()->addMinutes(15),
        ]);

        $call = Call::create([
            'mentor_session_id' => $session->id,
            'jitsi_room' => $room,
            'started_at' => now(),
        ]);

    return redirect()->route('live.room', $call);
    }
    public function end(Call $call)
    {
        abort_if($call->mentorSession->student_id !== auth()->id()
            && $call->mentorSession->mentor_id !== auth()->id(), 403);

        $call->update(['ended_at' => now()]);
        $call->mentorSession->update([
            'status' => 'finished',
            'ended_at' => now(),
        ]);

        return redirect('/live-calls');
    }
    public function joinLesson(Lesson $lesson)
    {
        abort_unless(auth()->user()->hasPaidCourse($lesson->course_id), 403);

        $call = Call::create([
            'lesson_id' => $lesson->id,
            'mentor_id' => $lesson->mentor_id,
            'student_id' => auth()->id,
            'jitsi_room' => $lesson->jitsi_room,
            'type' => 'paid',
            'started_at' => now()
        ]);

        return redirect()->route('live.room', $call);
    }
}
