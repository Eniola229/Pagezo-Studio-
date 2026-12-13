<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketMessage extends BaseModel
{
    protected $table = 'ticket_messages';

    protected function casts(): array
    {
        return ['attachments' => 'array', 'internal' => 'boolean'];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }
}
