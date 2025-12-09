<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SellerFundAddNotifications extends Notification
{
    use Queueable;

    public $fund;
    /**
     * Create a new notification instance.
     */
    public function __construct($fund)
    {
        $this->fund = $fund;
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


            ->subject('Seller Fund Added')
            ->view('emails.seller-mails.seller-fund-add-mail', [
              'admin' => $notifiable,
              'fund' => $this->fund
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
