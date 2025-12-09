<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusNotifications extends Notification implements ShouldQueue
{
    use Queueable;
      public $order;
      public $lastStatus;
      public $previousStatus;


    /**
     * Create a new notification instance.
     */
    public function __construct($order, $lastStatus, $previousStatus)
    {
        $this->order = $order;
        $this->lastStatus = $lastStatus;
        $this->previousStatus = $previousStatus;

    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
{

    return (new MailMessage)


        ->subject('Order Status has been changed')
        ->view('emails.common.order.order-status-change-mail', [
          'user' => $notifiable,
          'order' => $this->order,
          'last_status' => $this->lastStatus,
          'previous_status' => $this->previousStatus
        ]);

}

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
