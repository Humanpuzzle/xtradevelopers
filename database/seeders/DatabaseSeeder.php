<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Seeder;
use App\Models\EventRegistration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // User::factory(10)->create();

        $owner = User::factory()->create([
            'name' => 'Owner',
            'email' => 'krisztian.krassalkovics@gmail.com',
        ]);

        $users = User::factory()->count(20)->create();

        $events = Event::factory(15)->create();
        foreach ($events as $event) {
            $users
                ->shuffle()
                ->take(rand(2, min(10, $event->limit)))
                ->each(function ($user) use ($event) {
                    EventRegistration::factory()->create([
                        'event_id' => $event->id,
                        'user_id' => $user->id,
                ]);
            });
        }
    }
}
