<?php

declare(strict_types=1);

namespace App\Notifications\Billing;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** One mail for every billing message (payment failed, trial ending, plan ended, receipt, refund). */
class BillingNotice extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $subject, public array $lines, public ?string $actionText = null, public ?string $actionUrl = null)
    {
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->subject($this->subject)->greeting('Hello '.$notifiable->firstName());
        foreach ($this->lines as $line) {
            $mail->line($line);
        }

        return $this->actionUrl ? $mail->action($this->actionText ?? 'Open billing', $this->actionUrl) : $mail;
    }
}
