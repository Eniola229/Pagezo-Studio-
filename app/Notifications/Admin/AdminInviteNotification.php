<?php

declare(strict_types=1);

namespace App\Notifications\Admin;

use App\Models\AdminInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminInviteNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public AdminInvitation $invitation, public string $token)
    {
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $hours = (int) config('pagezo.admin.invite_ttl_hours');

        return (new MailMessage)
            ->subject('You have been invited to the '.brand()->name().' admin panel')
            ->greeting('Hello '.$this->invitation->name)
            ->line('You were invited to join the admin team as '.$this->invitation->role_name.'.')
            ->action('Accept invitation', admin_route('admin.invite.show', ['token' => $this->token]))
            ->line("This single-use link expires in {$hours} hours. You will choose a password and set up two-factor authentication.");
    }
}
