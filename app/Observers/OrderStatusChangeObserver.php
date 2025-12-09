<?php

namespace App\Observers;

use App\Models\OrderStatus;

class OrderStatusChangeObserver
{
    /**
     * Handle the OrderStatus "created" event.
     */
    public function created(OrderStatus $orderStatus): void
    {
        //
    }

    /**
     * Handle the OrderStatus "updated" event.
     */
    public function updated(OrderStatus $orderStatus): void
    {
        //
    }

    /**
     * Handle the OrderStatus "deleted" event.
     */
    public function deleted(OrderStatus $orderStatus): void
    {
        //
    }

    /**
     * Handle the OrderStatus "restored" event.
     */
    public function restored(OrderStatus $orderStatus): void
    {
        //
    }

    /**
     * Handle the OrderStatus "force deleted" event.
     */
    public function forceDeleted(OrderStatus $orderStatus): void
    {
        //
    }
}
