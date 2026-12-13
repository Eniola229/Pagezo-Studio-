<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;

/** One worker for every queue in config('pagezo.queues'), so nothing (emails, webhooks, tracking, media) is left unprocessed. */
class PagezoWork extends Command
{
    protected $signature = 'pagezo:work {--once : Process one job and exit} {--sleep=3} {--tries=3} {--max-time=3600}';

    protected $description = 'Run the queue worker on all Pagezo queues (webhooks, billing, emails, tracking, default, ai, media, video).';

    public function handle(): int
    {
        $queues = implode(',', (array) config('pagezo.queues'));
        $this->info('Queues, in priority order: '.$queues);

        return $this->call('queue:work', array_filter([
            '--queue' => $queues,
            '--sleep' => $this->option('sleep'),
            '--tries' => $this->option('tries'),
            '--max-time' => $this->option('max-time'),
            '--once' => $this->option('once') ?: null,
        ], fn ($v) => $v !== null));
    }
}
