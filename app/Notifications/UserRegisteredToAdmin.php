<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserRegisteredToAdmin extends Notification implements ShouldQueue
{
    use Queueable;
  protected $registered_user;
    /**
     * Create a new notification instance.
     */
    public function __construct(User $registered_user)
    {
        $this->registered_user = $registered_user;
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
      // ->subject('New User Registered for Review')
      ->subject('Kiribex.io - Receipt of Registration Request')
      ->view('emails.register-notification-to-admin', [
        'admin' => $notifiable,
        'registered_user' => $this->registered_user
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
