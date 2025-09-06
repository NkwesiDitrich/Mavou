@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Register Button (only show for members who haven't registered yet) --}}
    @if(auth()->user()->can('register', $event) && !$event->registrations->contains('user_id', auth()->id()))
        <form action="{{ route('events.register', $event->id) }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-success">Register for this Event</button>
        </form>
    @endif

    {{-- Event Details --}}
    <div class="card">
        <div class="card-body">
            <h1 class="card-title">{{ $event->name }}</h1>
            <p><strong>Slogan:</strong> {{ $event->slogan }}</p>
            <p><strong>Category:</strong> {{ $event->category }}</p>
            <p><strong>Description:</strong> {{ $event->description }}</p>
            <p><strong>Date:</strong> {{ $event->date }}</p>
            <p><strong>Time:</strong> {{ $event->start_time }} - {{ $event->end_time }}</p>
            <p><strong>Location:</strong> {{ $event->location }}</p>
            <p><strong>Organizer:</strong> {{ $event->organizer->name ?? 'Unknown' }}</p>
        </div>
    </div>

    <a href="{{ route('events.index') }}" class="btn btn-secondary mt-3">Back to Events</a>
</div>
@endsection
