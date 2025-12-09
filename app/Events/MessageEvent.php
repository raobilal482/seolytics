<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEvent implements ShouldBroadcast, ShouldDispatchAfterCommit
{
  use Dispatchable, InteractsWithSockets, SerializesModels;

  public $message;

  public function __construct($message)
  {
    $this->message = $message;
  }

  public function broadcastOn()
  {
    return new PrivateChannel('newmessage');
  }

  public function broadcastAs()
  {
    return 'MessageEvent';
  }
  // public function broadcastWith(): array
  // {
  //   return [
  //     'sender_id' => $this->message->sender_id,
  //     'receiver_id' => $this->message->receiver_id,
  //     'message' => $this->message->toArray(),
  // ];
  // }
}
