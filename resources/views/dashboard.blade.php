<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                {{-- Attendee Registered Events --}}
                @if(auth()->user()->registrations->count())
                    <h3 class="text-lg font-medium mb-2">Your Registered Events</h3>
                    <ul class="list-disc list-inside mb-4">
                        @foreach(auth()->user()->registrations as $registration)
                            <li>
                                <a href="{{ route('events.show', $registration->event->id) }}" class="text-blue-600 hover:underline">
                                    {{ $registration->event->name }} ({{ $registration->event->date }})
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                {{-- Organizer Events --}}
                @if(auth()->user()->organizerEvents->count())
                    <h3 class="text-lg font-medium mb-2">Your Organized Events</h3>
                    <ul class="list-disc list-inside mb-4">
                        @foreach(auth()->user()->organizerEvents as $event)
                            <li>
                                <a href="{{ route('organizer.events.edit', $event->id) }}" class="text-blue-600 hover:underline">
                                    {{ $event->name }} ({{ $event->date }})
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                {{-- Quick Search --}}
                <h3 class="text-lg font-medium mb-2">Search Events</h3>
                <form method="GET" action="{{ route('events.index') }}" class="mb-4">
                    <div class="flex flex-wrap gap-2">
                        <input type="text" name="search" class="border rounded px-2 py-1 flex-1" placeholder="Search by name or category" value="{{ request('search') }}">
                        <input type="date" name="date" class="border rounded px-2 py-1">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded">Search</button>
                        <a href="{{ route('events.index') }}" class="bg-gray-400 text-white px-4 py-1 rounded">Reset</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
