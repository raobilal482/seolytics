<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminSellerPaymentWithdrawCompletedNotifications extends Notification
{
    use Queueable;

    public $admin;
    public $order;
    public $payment;
    /**
     * Create a new notification instance.
     */
    public function __construct($admin, $order, $payment)
    {
        $this->admin = $admin;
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


            ->subject('Seller Payment with drawal completed')
            ->view('emails.admin-mails.admin-mail-seller-payment-withdraw-completed', [
              'admin' => $notifiable,
              'payment' => $this->payment,
              'order' => $this->order,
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
