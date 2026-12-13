<?php

declare(strict_types=1);

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $token, public string $broker = 'users')
    {
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $params = ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()];
        $url = $this->broker === 'admins' ? admin_route('admin.password.reset', $params) : app_route('password.reset', $params);
        $minutes = (int) config("auth.passwords.{$this->broker}.expire");

        return (new MailMessage)
            ->subject('Reset your '.brand()->name().' password')
            ->greeting('Hello '.($notifiable->name ?? ''))
            ->line('We received a request to reset your password.')
            ->action('Choose a new password', $url)
            ->line("This link expires in {$minutes} minutes. If you did not ask for it, you can ignore this email and your password will stay the same.");
    }
}
