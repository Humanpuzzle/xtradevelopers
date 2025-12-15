<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::query()
            ->where('starts_at', '>=', now())
            ->withCount('eventRegistrations')
            ->withExists([
                'eventRegistrations as is_registered' => function ($query) {
                    $query->where('user_id', auth()->id());
                }
            ])
            ->orderBy('starts_at', 'asc')
            ->paginate(9)
            ->withQueryString();

        return inertia('Home', [
            'events' => $events,
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Register the authenticated user for the specified event.
    */
    public function register(Event $event)
    {
        $user = Auth::user();

        // Ellenőrizzük, hogy már jelentkezett-e
        if ($event->eventRegistrations()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Már jelentkeztél erre az eseményre.');
        }

        // Ellenőrizzük, hogy van-e még hely
        if ($event->eventRegistrations()->count() >= $event->limit) {
            return back()->with('error', 'Az esemény betelt.');
        }

        // Hozzáadás
        $event->eventRegistrations()->create([
            'user_id' => $user->id
        ]);

        return back()->with('success', 'Sikeres jelentkezés!');
    }

}
