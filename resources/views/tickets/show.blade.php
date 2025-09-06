@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">My Ticket</h1>

    <div class="card">
        <div class="card-body">
            <h2>{{ $registration->event->name }}</h2>
            <p><strong>Slogan:</strong> {{ $registration->event->slogan }}</p>
            <p><strong>Category:</strong> {{ $registration->event->category }}</p>
            <p><strong>Date:</strong> {{ $registration->event->date }}</p>
            <p><strong>Time:</strong> {{ $registration->event->start_time }} - {{ $registration->event->end_time }}</p>
            <p><strong>Location:</strong> {{ $registration->event->location }}</p>
            <p><strong>Ticket Number:</strong> {{ $registration->ticket_number }}</p>
        </div>
    </div>

    <a href="{{ route('registrations.my') }}" class="btn btn-secondary mt-3">Back to My Events</a>
</div>
@endsection
