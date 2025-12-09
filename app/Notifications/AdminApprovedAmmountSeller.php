<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminApprovedAmmountSeller extends Notification
{
    use Queueable;

    protected $seller,$user;
    /**
     * Create a new notification instance.
     */
    public function __construct($seller_id,User $user)
    {
        $this->seller = User::findOrfail($seller_id);
        $this->user = $user;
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
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Admin Approved Amount Seller')
                    ->view('emails.admin-approved-amount-seller',[
                              'seller' => $this->seller,
                              'admin' => $this->user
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
