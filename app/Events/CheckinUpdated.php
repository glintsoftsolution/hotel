<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;

class CheckinUpdated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $checkins;

    /**
     * Create a new event instance.
     */
    public function __construct($checkins)
    {
        $this->checkins = $checkins;
    }

    /**
     * The channel the event should broadcast on.
     */
    public function broadcastOn()
    {
        return new Channel('checkin-channel');
    }

    /**
     * The event name that will be broadcast.
     */
    public function broadcastAs()
    {
        return 'checkin-updated';
    }
}
