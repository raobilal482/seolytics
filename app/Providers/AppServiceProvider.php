<?php

namespace App\Providers;

use App\Models\DisputeStatus;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderDispute;
use App\Models\OrderStatus;
use App\Models\Ticket;
use App\Notifications\OrderStatusNotifications;
use App\Observers\DisputeObserver;
use App\Observers\MessageObserver;
use App\Observers\OrderDisputeObserver;
use App\Observers\OrderObserver;
use App\Observers\OrderStatusChangeObserver;
use App\Observers\TicketObserver;
use Illuminate\Support\ServiceProvider;
use Stripe\Issuing\Dispute;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    Message::observe(MessageObserver::class);
    Order::observe(OrderObserver::class);
    OrderStatus::observe(OrderStatusChangeObserver::class);
    OrderDispute::observe(OrderDisputeObserver::class);
    Ticket::observe(TicketObserver::class);



  }
}
