<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Admin;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;

class SupportTicketPolicy
{
    public function view(Authenticatable $user, SupportTicket $ticket): bool
    {
        return ($user instanceof User && $ticket->user_id === $user->getKey())
            || ($user instanceof Admin && $user->can('support.reply'));
    }

    public function reply(Authenticatable $user, SupportTicket $ticket): bool
    {
        return $this->view($user, $ticket);
    }
}
