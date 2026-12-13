<?php

declare(strict_types=1);

namespace App\Notifications\Support;

use App\Models\SupportTicket;
use App\Models\TicketMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/** Sent to the customer when support replies. Always emailed, and shown in the chat panel notifications tab. */
class TicketReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public SupportTicket $ticket, public TicketMessage $message)
    {
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Re: '.$this->ticket->subject)
            ->greeting('Hello '.$notifiable->firstName())
            ->line('Our team replied to your conversation:')
            ->line(Str::limit($this->message->body, 600))
            ->action('Open conversation', app_route('app.support.index', ['ticket' => $this->ticket->getKey()]));
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Support replied',
            'body' => Str::limit($this->message->body, 120),
            'ticket_id' => $this->ticket->getKey(),
            'icon' => 'life-buoy',
        ];
    }
}
