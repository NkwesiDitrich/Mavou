@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">My Registered Events</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Event</th>
                <th>Date</th>
                <th>Time</th>
                <th>Ticket</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $reg)
                <tr>
                    <td>{{ $reg->event->name }}</td>
                    <td>{{ $reg->event->date }}</td>
                    <td>{{ $reg->event->start_time }} - {{ $reg->event->end_time }}</td>
                    <td>{{ $reg->ticket_number }}</td>
                    <td>
                        <a href="{{ route('tickets.show', $reg->id) }}" class="btn btn-info btn-sm">View Ticket</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No registered events.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
