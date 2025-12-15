<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventNewRegistrationNotification  extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Event $event, public User $user) { }

    public function build()
    {
        return $this->subject('Esemény regisztráció megerősítve' . $this->event->name)
                    ->view('emails.event_new_registration_notification')
                    ->with([
                        'event' => $this->event,
                        'user' => $this->user,
                    ]);
    }
}
