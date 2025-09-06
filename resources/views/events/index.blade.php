@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">All Events</h1>

    {{-- Only show "Create Event" button for organizers --}}
    @can('organize')
        <a href="{{ route('organizer.events.create') }}" class="btn btn-primary mb-3">Create Event</a>
    @endcan

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('events.index') }}" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search by name or category" value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
        <div class="col-md-3">
            <a href="{{ route('events.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slogan</th>
                <th>Category</th>
                <th>Date</th>
                <th>Location</th>
                <th>Organizer</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
                <tr>
                    <td>{{ $event->name }}</td>
                    <td>{{ $event->slogan }}</td>
                    <td>{{ $event->category }}</td>
                    <td>{{ $event->date }} ({{ $event->start_time }} - {{ $event->end_time }})</td>
                    <td>{{ $event->location }}</td>
                    <td>{{ $event->organizer->name ?? 'Unknown' }}</td>
                    <td>
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-info btn-sm">View</a>

                        {{-- Only organizers can manage their events --}}
                        @can('manage', $event)
                            <a href="{{ route('organizer.events.edit', $event->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('organizer.events.destroy', $event->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this event?')">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No events available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
