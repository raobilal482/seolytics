<?php

namespace App\Observers;

use App\Events\MessageEvent;
use App\Events\MessagePushEvent;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class MessageObserver
{
    /**
     * Handle the Message "created" event.
     */
    public function created(Message $message): void
    {

      $notification = [
        'created_for' => $message->receiver_id,
        'created_by' => Auth::user()->id,
        'reference_type' => 'message',
        'reference_id' => $message->id,
        'content' => 'New Message',
        'is_read' => 0,
      ];
      $object = Notification::notificationCreate($notification);
      $notify = Notification::with('createdFor')
                ->with('createdBy')
                ->where('is_read', Notification::UNREAD)
                ->where('created_for', $message->receiver_id)
                ->get();
      if($object){
        broadcast(new MessagePushEvent($notify))->toOthers();
      }
    }

    /**
     * Handle the Message "updated" event.
     */
    public function updated(Message $message): void
    {
        //
    }

    /**
     * Handle the Message "deleted" event.
     */
    public function deleted(Message $message): void
    {
        //
    }

    /**
     * Handle the Message "restored" event.
     */
    public function restored(Message $message): void
    {
        //
    }

    /**
     * Handle the Message "force deleted" event.
     */
    public function forceDeleted(Message $message): void
    {
        //
    }
}
