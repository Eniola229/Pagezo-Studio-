<?php

declare(strict_types=1);

namespace App\Notifications\Support;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage $contact)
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
            ->subject('Contact form: '.$this->contact->subject)
            ->replyTo($this->contact->email, $this->contact->name)
            ->line('From: '.$this->contact->name.' <'.$this->contact->email.'>')
            ->line($this->contact->message);
    }
}
