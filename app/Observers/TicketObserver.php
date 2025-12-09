<?php

namespace App\Observers;

use App\Events\admin\AdminTicketCreateEvent;
use App\Events\TestingEvent;
use App\Models\Notification;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TicketObserver
{
  /**
   * Handle the Ticket "created" event.
   */
  public function created(Ticket $ticket): void
  {
    $admin = User::where('current_role', User::ADMIN)->first();
    $notificationData = [
      'reference_type' => 'ticket_created',
      'reference_id' => $ticket->id,
      'content' => 'A new Ticket has been Created',
      'is_read' => 0,
      'created_by' => Auth::user()->id,
      'created_for' => $admin->id,
      'created_at' => now(),
      'updated_at' => now(),
    ];

    Notification::insert($notificationData);
    $AdminTicketnotify = Notification::with('createdFor')->with('createdBy')->where('created_for', $admin->id)->get();

    broadcast(new AdminTicketCreateEvent($AdminTicketnotify, $admin->id));

    broadcast(new TestingEvent($AdminTicketnotify));
  }

  /**
   * Handle the Ticket "updated" event.
   */
  public function updated(Ticket $ticket): void
  {
    //
  }

  /**
   * Handle the Ticket "deleted" event.
   */
  public function deleted(Ticket $ticket): void
  {
    //
  }

  /**
   * Handle the Ticket "restored" event.
   */
  public function restored(Ticket $ticket): void
  {
    //
  }

  /**
   * Handle the Ticket "force deleted" event.
   */
  public function forceDeleted(Ticket $ticket): void
  {
    //
  }
}
