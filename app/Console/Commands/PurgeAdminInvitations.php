<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\AdminInvitation;
use Illuminate\Console\Command;

class PurgeAdminInvitations extends Command
{
    protected $signature = 'admin:purge-invitations';

    protected $description = 'Delete expired or revoked admin invitations older than 30 days.';

    public function handle(): int
    {
        $count = AdminInvitation::query()->whereNull('accepted_at')
            ->where(fn ($q) => $q->where('expires_at', '<', now()->subDays(30))->orWhere('revoked_at', '<', now()->subDays(30)))
            ->delete();
        $this->info("Deleted {$count} old invitations.");

        return self::SUCCESS;
    }
}
