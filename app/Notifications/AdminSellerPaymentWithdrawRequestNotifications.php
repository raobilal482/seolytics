<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminSellerPaymentWithdrawRequestNotifications extends Notification
{
    use Queueable;
    public $admin;
    public $order;
    public $payment;
    public $is_requested;
    /**
     * Create a new notification instance.
     */
    public function __construct($admin, $order, $payment, $is_requested)
    {
        $this->admin = $admin;
        $this->order = $order;
        $this->payment = $payment;
        $this->is_requested = $is_requested;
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


        ->subject('Seller Request payment withdrawal')
        ->view('emails.admin-mails.admin-mail-seller-payment-withdraw-request', [
          'admin' => $notifiable,
          'payment' => $this->payment,
          'order' => $this->order,
          'adadmin' => $this->admin,
          'is_requested' => $this->is_requested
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
