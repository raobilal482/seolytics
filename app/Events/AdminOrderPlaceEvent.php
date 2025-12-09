<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdminOrderPlaceEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notification;
    public $adminId;

    /**
     * Create a new event instance.
     *
     * @param mixed $notification
     * @param int $adminId
     */
    public function __construct($notification, $adminId)
    {
        $this->notification = $notification;
        $this->adminId = $adminId;
    }


    public function broadcastOn(): Channel
    {
        return new PrivateChannel('adminorderplacenotification.'.$this->adminId);
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith()
    {
        return [
            'notification' => $this->notification,
            'adminId' => $this->adminId,
        ];
    }

    /**
     * Get the broadcast event name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'AdminOrderPlaceEvent';
    }
}
