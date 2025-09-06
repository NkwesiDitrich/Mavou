@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">All Events</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Organizer</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
                <tr>
                    <td>{{ $event->name }}</td>
                    <td>{{ $event->organizer->name ?? 'Unknown' }}</td>
                    <td>{{ $event->date }} ({{ $event->start_time }} - {{ $event->end_time }})</td>
                    <td>
                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this event?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No events found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
