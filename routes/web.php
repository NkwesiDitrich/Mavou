<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\EventController;
use App\Http\Controllers\Web\RegistrationController;
use App\Http\Controllers\Web\TicketController;
use App\Http\Controllers\Web\OrganizerEventController;

// --- PUBLIC ROUTES ---
Route::get('/', function () {
    return view('welcome');
});
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    return view('dashboard'); // your dashboard.blade.php
})->name('dashboard');

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth', 'verified'])->group(function () {

    // --- User Profile ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Member / Public Event Routes ---
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [EventController::class, 'index'])->name('index');                  // List all events
        Route::get('/{event}', [EventController::class, 'show'])->name('show');            // Show event details

        // Registration for members/attendees
        Route::post('/{event}/register', [RegistrationController::class, 'store'])->name('register');
    });

    // Member Registrations & Tickets
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])->name('registrations.my');
    Route::get('/tickets/dashboard', [TicketController::class, 'dashboard'])->name('tickets.dashboard');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    // --- Organizer Routes ---
    Route::middleware('can:organize')->prefix('organizer')->name('organizer.')->group(function () {
        Route::get('/events', [OrganizerEventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [OrganizerEventController::class, 'create'])->name('events.create');
        Route::post('/events', [OrganizerEventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [OrganizerEventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [OrganizerEventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [OrganizerEventController::class, 'destroy'])->name('events.destroy');

        // Attendee management
        Route::get('/events/{event}/attendees', [OrganizerEventController::class, 'attendees'])->name('events.attendees');
        Route::post('/events/{event}/attendees/{registration}/checkin', [OrganizerEventController::class, 'checkin'])->name('events.attendees.checkin');
        Route::delete('/events/{event}/attendees/{registration}', [OrganizerEventController::class, 'removeAttendee'])->name('events.attendees.remove');
    });

    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Users
    Route::get('/users', [App\Http\Controllers\Web\AdminController::class, 'users'])->name('users.index');
    Route::delete('/users/{user}', [App\Http\Controllers\Web\AdminController::class, 'destroyUser'])->name('users.destroy');

    // Events
    Route::get('/events', [App\Http\Controllers\Web\AdminController::class, 'events'])->name('events.index');
    Route::delete('/events/{event}', [App\Http\Controllers\Web\AdminController::class, 'destroyEvent'])->name('events.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])->name('registrations.my');
    Route::get('/tickets/dashboard', [TicketController::class, 'dashboard'])->name('tickets.dashboard');
    Route::get('/tickets/{id}', [TicketController::class, 'show'])->name('tickets.show');
});
});

require __DIR__.'/auth.php';
