@extends('layouts.app')

@section('content')
<div class="container">
    <h1>My Events Dashboard</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Event</th>
                <th>Date</th>
                <th>Ticket Number</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $reg)
                <tr>
                    <td>{{ $reg->event->name }}</td>
                    <td>{{ $reg->event->date }}</td>
                    <td>{{ $reg->ticket_number }}</td>
                    <td>{{ $reg->checked_in ? 'Checked-in' : 'Not checked-in' }}</td>
                    <td>
                        <a href="{{ route('tickets.show', $reg->id) }}" class="btn btn-info btn-sm">View Ticket</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No registered events found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
