<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminBuyerFundAddNotifications extends Notification
{
    use Queueable;

    public $fund;
    public $buyer;

    /**
     * Create a new notification instance.
     */
    public function __construct($fund,$buyer)
    {
        $this->fund = $fund;
        $this->buyer = $buyer;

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
         // Assuming you have an order object available in the class

        return (new MailMessage)


            ->subject('Buyer Fund has been added')
            ->view('emails.admin-mails.admin-buyer-fund-add-mail', [
              'admin' => $notifiable,
              'fund' => $this->fund,
              'buyer' => $this->buyer,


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
