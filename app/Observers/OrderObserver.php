<?php

namespace App\Observers;

use App\Events\AdminOrderPlaceEvent;
use App\Events\SellerOrderPlaceEvent;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use App\Notifications\AdminOrderNotifiations;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;


class OrderObserver
{
  /**
   * Handle the Order "created" event.
   */
  public function created(Order $order): void
  {

    $notificationData = [
      'reference_type' => 'order_place',
      'reference_id' => $order->id,
      'content' => 'A new Order has been Placed',
      'is_read' => 0,
      'created_at' => now(),
      'updated_at' => now(),
    ];

    $notifications = [];

    $notifications[] = array_merge($notificationData, [
      'created_for' => $order->seller_id,
      'created_by' => Auth::user()->id,
    ]);
    $admin = User::where('current_role', User::ADMIN)->first();
    $notifications[] = array_merge($notificationData, [
      'created_for' => $admin->id,
      'created_by' => Auth::user()->id,
    ]);

    Notification::insert($notifications);


    $BuyerOrdernotify = Notification::with('createdFor')->with('createdBy')->where('created_for', $order->buyer_id)->get();
    $SellerOrdernotify = Notification::with('createdFor')->with('createdBy')->where('created_for', $order->seller_id)->get();
    $AdminOrdernotify = Notification::with('createdFor')->with('createdBy')->where('created_for', $admin->id)->get();
    
    // broadcast(new BuyerOrderPlaceEvent($BuyerOrdernotify))->toOthers();
    // $sellerId=$order->seller_id;
    broadcast(new AdminOrderPlaceEvent($AdminOrdernotify, $admin->id));
    broadcast(new SellerOrderPlaceEvent($SellerOrdernotify, $order->seller));
  }

  /**
   * Handle the Order "updated" event.
   */
  public function updated(Order $order): void
  {
    //
  }

  /**
   * Handle the Order "deleted" event.
   */
  public function deleted(Order $order): void
  {
    //
  }

  /**
   * Handle the Order "restored" event.
   */
  public function restored(Order $order): void
  {
    //
  }

  /**
   * Handle the Order "force deleted" event.
   */
  public function forceDeleted(Order $order): void
  {
    //
  }
}
