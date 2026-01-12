@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <h1 class="text-2xl font-bold">My availability</h1>

        <form method="POST" action="{{ route('mentor.slots.store') }}"
            class="bg-white/5 p-4 rounded-xl grid grid-cols-4 gap-4">
            @csrf
            <input type="datetime-local" name="starts_at" class="bg-black/30 p-2 rounded">
            <input type="datetime-local" name="ends_at" class="bg-black/30 p-2 rounded">
            <input type="number" name="price" placeholder="Price ₸" class="bg-black/30 p-2 rounded">
            <button class="bg-emerald-500 text-black rounded">Add Slot</button>
        </form>

        <div class="grid gap-3">
            @foreach ($slots as $slot)
                <div class="flex justify-between items-center bg-white/5 p-3 rounded-xl">
                    <div>
                        {{ $slot->starts_at->format('d M H:i') }} →
                        {{ $slot->ends_at->format('H:i') }}
                        <span class="text-zinc-400">{{ $slot->price }}₸</span>
                    </div>

                    @if (!$slot->is_booked)
                        <form method="POST" action="{{ route('mentor.slots.delete', $slot) }}">
                            @csrf @method('DELETE')
                            <button class="text-red-400">Delete</button>
                        </form>
                    @else
                        <span class="text-emerald-400">Booked</span>
                    @endif
                </div>
            @endforeach
        </div>

    </div>
@endsection
