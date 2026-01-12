@extends('layouts.app')
@section('content')
    <div class="h-full flex flex-col bg-black text-white">
        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-3 border-b border-white/10">
            <div>
                <h2 class="text-xl font-semibold">Live Call</h2>
                <p class="text-sm text-zinc-400">
                    Mentor: {{ $call->mentorSession->mentor->name }} |
                    Room: {{ $call->jitsi_room }} |
                    Type: {{ strtoupper($call->mentorSession->type) }}
                </p>
            </div>
            <div class="flex items-center gap-4">
                <div id="timer" class="text-red-400 font-mono"></div>
                <form method="POST" action="/calls/{{ $call->id }}/end">
                    @csrf
                    <button class="bg-red-600 px-4 py-2 rounded hover:bg-red-700">
                        End Call
                    </button>
                </form>
            </div>
        </div>
        {{-- Video --}}
        <div id="jitsi" class="flex-1 bg-black"></div>
    </div>
    <script>
        console.log("Jitsi API:", window.JitsiMeetExternalAPI);
        if (!window.JitsiMeetExternalAPI) {
            alert("Jitsi API not loaded");
        }
        // Limits from backend
        const LIMIT_MINUTES = {
            free: 15,
            trial: 30,
            paid: 120
        };
        let seconds = LIMIT_MINUTES["{{ $call->mentorSession->type }}"] * 60;
        const timerEl = document.getElementById("timer");

        function renderTimer() {
            const m = Math.floor(seconds / 60);
            const s = String(seconds % 60).padStart(2, "0");
            timerEl.innerText = `Time left: ${m}:${s}`;
        }
        renderTimer();
        const interval = setInterval(() => {
            const now = new Date().getTime();
            const diff = end - now;

            if (diff <= 0) {
                timerEl.innerText = "Session ended";
                api.executeCommand("hangup");
                window.location = "/live-calls";
            } else {
                const m = Math.floor(diff / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                timerEl.innerText = `Time left: ${m}:${s.toString().padStart(2,'0')}`;
            }
        }, 1000);
        // Start Jitsi
        const api = new JitsiMeetExternalAPI("meet.jit.si", {
            roomName: "{{ $call->jitsi_room }}",
            parentNode: document.querySelector("#jitsi"),
            width: "100%",
            height: "100%",
            userInfo: {
                displayName: "{{ auth()->user()->name }}"
            }
        });
        // Save when user leaves
        api.addEventListener('readyToClose', () => {
            fetch("/calls/{{ $call->id }}/end", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                }
            });
        });
    </script>
@endsection
