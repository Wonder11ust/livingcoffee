<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class KopiDikirimEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $pesan;
    public $timestamp;

    public function __construct($pesan)
    {
        $this->pesan = $pesan;
        $this->timestamp = now()->format('H:i:s');
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new Channel('kopi-channel');
    }

    public function broadcastAs()
    {
        return 'kopi.dikirim';
    }

     public function broadcastWith()
    {
        return [
            'pesan' => $this->pesan,
            'timestamp' => $this->timestamp
        ];
    }
}
