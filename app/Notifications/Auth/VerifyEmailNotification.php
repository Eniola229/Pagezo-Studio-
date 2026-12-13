<?php

declare(strict_types=1);

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerifyEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = app_signed_route('verification.verify', [
            'id' => $notifiable->getKey(),
            'hash' => sha1($notifiable->getEmailForVerification()),
        ], now()->addMinutes(60));

        return (new MailMessage)
            ->subject('Verify your email for '.brand()->name())
            ->greeting('Welcome, '.$notifiable->firstName())
            ->line('Please confirm your email address to start creating.')
            ->action('Verify email', $url)
            ->line('This link expires in 60 minutes. If you did not create an account, you can ignore this email.');
    }
}
