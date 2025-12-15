<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;


Route::get('/', [EventController::class, 'index'])->name('events.index');

Route::middleware(['auth'])->group(function () {
    Route::resource('events', EventController::class)
        ->except(['index', 'show']);

    Route::post('/events/{event}/register', [EventController::class, 'register'])
        ->name('events.register');

    Route::get('events/{event}/edit', [EventController::class, 'edit'])
        ->name('events.edit');

    Route::put('events/{event}', [EventController::class, 'update'])
        ->name('events.update');

    Route::delete('events/{event}', [EventController::class, 'destroy'])
        ->name('events.destroy');

    Route::get('events/create', [EventController::class, 'create'])
        ->name('events.create');

    Route::post('events', [EventController::class, 'store'])
        ->name('events.store');

});


Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
