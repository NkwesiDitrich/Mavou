@extends('layouts.app')

@section('content')
<div class="container">
    <h1>My Organized Events</h1>
    <a href="{{ route('organizer.events.create') }}" class="btn btn-primary mb-3">Create New Event</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($events->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr>
                    <td>{{ $event->name }}</td>
                    <td>{{ $event->category }}</td>
                    <td>{{ $event->date }}</td>
                    <td>
                        <a href="{{ route('organizer.events.edit', $event->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('organizer.events.destroy', $event->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        <a href="{{ route('organizer.events.attendees', $event->id) }}" class="btn btn-info btn-sm">Attendees</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No events created yet.</p>
    @endif
</div>
@endsection
