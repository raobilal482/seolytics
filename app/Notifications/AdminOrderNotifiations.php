<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class AdminOrderNotifiations extends Notification
{
    use Queueable;

    protected $order, $seller, $buyer;
    // protected $seller;
    // protected $buyer;

    /**
     * Create a new notification instance.
     */
    public function __construct($order,$buyer,$seller)
    {
        $this->order = $order;
        $this->buyer = $buyer;
        $this->seller = $seller;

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


    // Log::debug('Order', ['message' => $this->order]);
    // Log::debug('Buyer', ['buyer' => $this->buyer]);
    // Log::debug('Seller', ['seller' => $this->seller]);

    return (new MailMessage)
        ->subject('New Order Placed - Guest Post Publication')
        ->view('emails.admin-mails.admin-order-place-mail', [
          'admin' => $notifiable,
          'order' => $this->order,
          'buyer' => $this->buyer,
          'seller' => $this->seller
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
