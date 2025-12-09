<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SellerPaymentWithdrawCompletedNotifications extends Notification
{
    use Queueable;

    public $user;
    public $order;
    public $payment;
    /**
     * Create a new notification instance.
     */
    public function __construct($user, $order, $payment)
    {
        $this->user = $user;
        $this->order = $order;
        $this->payment = $payment;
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


            ->subject('Seller payment with drawal completed')
            ->view('emails.seller-mails.seller-payment-withdraw-completed', [
              'admin' => $notifiable,
              'payment' => $this->payment,
              'order' => $this->order,
              'user' => $this->user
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
