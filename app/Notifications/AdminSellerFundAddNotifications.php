<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminSellerFundAddNotifications extends Notification
{
    use Queueable;

      public $admin;
      public $fund;
    /**
     * Create a new notification instance.
     */
    public function __construct($admin, $fund)
    {
        $this->admin = $admin;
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


            ->subject('Seller Fund has been added')
            ->view('emails/admin-mails/admin-seller-fund-add-mail', [
              'admin' => $notifiable,
              'fund' => $this->fund,
              'adadmin' => $this->admin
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
