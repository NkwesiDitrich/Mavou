@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Attendees for "{{ $event->name }}"</h1>
    <a href="{{ route('organizer.events.index') }}" class="btn btn-secondary mb-3">Back to My Events</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($attendees->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Checked In</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendees as $registration)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $registration->user->name }}</td>
                    <td>{{ $registration->user->email }}</td>
                    <td>{{ $registration->checked_in ? 'Yes' : 'No' }}</td>
                    <td>
                        @if(!$registration->checked_in)
                        <form action="{{ route('organizer.events.attendees.checkin', [$event->id, $registration->id]) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Check-in</button>
                        </form>
                        @endif
                        <form action="{{ route('organizer.events.attendees.remove', [$event->id, $registration->id]) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Remove this attendee?')" class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No attendees registered yet.</p>
    @endif
</div>
@endsection
