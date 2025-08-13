<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewCoffeeAdded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $coffee;

    /**
     * Create a new event instance.
     */
    public function __construct($coffee)
    {
        $this->coffee = $coffee;
    }

   
    public function broadcastOn()
    {
        return new Channel('kopi-channel');
    }

    public function broadcastAs()
    {
        return 'coffee-added';
    }

  public function broadcastWith()
    {
     return ['coffee' => $this->coffee];
    }

}
