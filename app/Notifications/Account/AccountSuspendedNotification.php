<?php

declare(strict_types=1);

namespace App\Notifications\Account;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountSuspendedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $reason, public bool $suspended = true)
    {
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->greeting('Hello '.$notifiable->firstName());

        if ($this->suspended) {
            return $mail->subject('Your '.brand()->name().' account has been suspended')
                ->line('Your account was suspended for this reason:')
                ->line($this->reason)
                ->line('Nothing has been deleted. Running jobs were cancelled and reserved credits were refunded. To appeal, reply to this email or contact '.setting('site.support_email', config('pagezo.defaults.support_email')).'.');
        }

        return $mail->subject('Your '.brand()->name().' account is active again')
            ->line('Your account has been restored and you can sign in again.')
            ->action('Sign in', app_route('login'));
    }
}
