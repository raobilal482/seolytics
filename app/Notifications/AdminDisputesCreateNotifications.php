<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminDisputesCreateNotifications extends Notification
{
    use Queueable;



    public $dispute;

    /**
     * Create a new notification instance.
     */
    public function __construct($dispute)
    {

        $this->dispute = $dispute;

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


            ->subject('New Dispute Created')
            ->view('emails.common.disputes.admin-disputes-create-mail', [
              'admin' => $notifiable,
              'dispute' => $this->dispute,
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
