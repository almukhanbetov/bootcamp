@extends('layouts.app')

@section('content')

<div class="grid grid-cols-3 gap-4">
@foreach($featured as $course)
    <div class="rounded-xl bg-white/5 p-4">
        <div class="font-semibold">{{ $course->title }}</div>
        <div class="text-sm text-zinc-400">{{ $course->price }} ₸</div>
    </div>
@endforeach
</div>

@endsection