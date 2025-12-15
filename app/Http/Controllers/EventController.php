<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Mail\EventRegistrationConfirmed;
use App\Mail\EventNewRegistrationNotification;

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
                    $query->where('user_id', Auth::id());
                }
            ])
            ->whereNull('deleted_at')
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
        abort_unless(Auth::check(), 403);
        return inertia('Events/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'limit' => ['required', 'integer', 'min:1'],
            'starts_at' => ['required', 'date', 'after:now'],
            'image' => ['nullable', 'image', 'max:3072'], // 3MB
        ]);

        $event = new Event();
        $event->user_id = Auth::id();
        $event->name = $validated['name'];
        $event->description = $validated['description'];
        $event->limit = $validated['limit'];
        $event->starts_at = $validated['starts_at'];

        if ($request->hasFile('image')) {
            $event->image_path = $request->file('image')
                ->store('events', 'public');
        }

        $event->save();

        return redirect()
            ->route('events.index')
            ->with('success', 'Esemény sikeresen létrehozva');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        return Inertia::render('Events/Edit', [
            'event' => $event,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'limit' => ['required', 'integer', 'min:1'],
            'starts_at' => ['required', 'date'],
            'image' => ['nullable', 'image', 'max:3072'],
        ]);

        // Ha új kép érkezik
        if ($request->hasFile('image')) {
            // régi törlése
            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);
            }

            $validated['image_path'] = $request
                ->file('image')
                ->store('events', 'public');
        }

        $event->update($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Esemény sikeresen frissítve');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);
        $event->delete();
        return redirect()
            ->route('events.index')
            ->with('success', 'Esemény sikeresen törölve.');
    }

    /**
     * Register the authenticated user for the specified event.
    */
    public function register(Event $event)
    {
        $user = Auth::user();

        // all event registration logic inside a transaction
        try {
            DB::transaction(function () use ($event, $user) {
                // Lock the event row for update
                $event = Event::where('id', $event->id)->lockForUpdate()->first();

                // Ellenőrizzük, hogy már jelentkezett-e
                if ($event->eventRegistrations()->where('user_id', $user->id)->exists()) {
                    throw new \Exception('Már jelentkeztél erre az eseményre.');
                }

                // Ellenőrizzük, hogy van-e még hely
                if ($event->eventRegistrations()->count() >= $event->limit) {
                    throw new \Exception('Az esemény betelt.');
                }

                // Hozzáadás
                $event->eventRegistrations()->create([
                    'user_id' => $user->id
                ]);

            });

            // e-mail kuldes jelentkezőnek, esemény létrehozójának
            Mail::to($event->user->email)->send(new EventRegistrationConfirmed($event, $user));
            Mail::to($user->email)->send(new EventNewRegistrationNotification($event, $user));

            // újra lekérjük a frissített event adatot a frontendhez
            $event->loadCount('eventRegistrations');
            $event->is_registered = true;

            return response()->json([
                'success' => 'Sikeres jelentkezés!',
                'event' => [
                    'id' => $event->id,
                    'event_registrations_count' => $event->event_registrations_count,
                    'is_registered' => true,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
