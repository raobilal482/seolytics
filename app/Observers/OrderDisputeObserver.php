<?php

namespace App\Observers;
use App\Events\admin\AdminDisputeCreateEvent;
use App\Events\buyer\BuyerDisputeCreateEvent;
use App\Events\seller\SellerDisputeCreateEvent;
use App\Events\TestingEvent;
use App\Models\Notification;
use App\Models\OrderDispute;
use App\Models\User;
use App\Notifications\AdminDisputesCreateNotifications;
use App\Notifications\UserDisputesCreateNotifications;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderDisputeObserver
{
  /**
   * Handle the OrderDispute "created" event.
   */
  public function created(OrderDispute $orderDispute): void
  {

    $notificationData = [
      'reference_type' => 'dispute_created',
      'reference_id' => $orderDispute->id,
      'content' => 'A Dispute is created against you',
      'is_read' => 0,
      'created_at' => now(),
      'updated_at' => now(),
      'created_by' => Auth::user()->id,
    ];

    $notifications = [];

    $notifications[] = array_merge($notificationData, [
      'created_for' => $orderDispute->order->seller_id,

    ]);

    $notifications[] = array_merge($notificationData, [
      'created_for' => $orderDispute->order->buyer_id,

    ]);
    $admin = User::where('current_role', User::ADMIN)->first();
    $notifications[] = array_merge($notificationData, [
      'created_for' => $admin->id,

    ]);

    Notification::insert($notifications);
    $SellerDisputenotify = Notification::with('createdFor')->with('createdBy')->where('created_for', $orderDispute->order->seller_id)->get();
    $BuyerDisputenotify = Notification::with('createdFor')->with('createdBy')->where('created_for', $orderDispute->order->buyer_id)->get();
    $AdminDisputenotify = Notification::with('createdFor')->with('createdBy')->where('created_for', $admin->id)->get();

    if (Auth::user()->current_role == User::BUYER) {
      broadcast(new SellerDisputeCreateEvent($SellerDisputenotify, $orderDispute->order->seller_id))->toOthers();
      Auth::user()->notify(new UserDisputesCreateNotifications($orderDispute));

    }
    if (Auth::user()->current_role == User::SELLER) {
      broadcast(new BuyerDisputeCreateEvent($BuyerDisputenotify, $orderDispute->order->buyer_id))->toOthers();
      Auth::user()->notify(new UserDisputesCreateNotifications($orderDispute));
    }
    broadcast(new AdminDisputeCreateEvent($AdminDisputenotify, $admin->id));

    $admin->notify(new AdminDisputesCreateNotifications($orderDispute));

   }

  /**
   * Handle the OrderDispute "updated" event.
   */
  public function updated(OrderDispute $orderDispute): void
  {
    //
  }

  /**
   * Handle the OrderDispute "deleted" event.
   */
  public function deleted(OrderDispute $orderDispute): void
  {
    //
  }

  /**
   * Handle the OrderDispute "restored" event.
   */
  public function restored(OrderDispute $orderDispute): void
  {
    //
  }

  /**
   * Handle the OrderDispute "force deleted" event.
   */
  public function forceDeleted(OrderDispute $orderDispute): void
  {
    //
  }


}
