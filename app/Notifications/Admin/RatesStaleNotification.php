<?php

declare(strict_types=1);

namespace App\Notifications\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RatesStaleNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $hours)
    {
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Exchange rates are out of date')
            ->line("The daily exchange rate update has failed and the stored rates are older than {$this->hours} hours.")
            ->line('Prices in other currencies are using the last known rates. Open Admin > Currency to refresh them.')
            ->action('Open Currency settings', admin_route('admin.settings.currency'));
    }
}
