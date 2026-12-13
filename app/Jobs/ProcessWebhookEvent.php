<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\WebhookEvent;
use App\Services\Billing\BillingProcessor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

/** Handles one stored webhook. Retries with backoff so out-of-order events (the dependency arrives later) settle by themselves. */
class ProcessWebhookEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 8;

    public function __construct(public string $eventId)
    {
        $this->onQueue('webhooks');
    }

    public function backoff(): array
    {
        return [10, 30, 60, 180, 600, 1800, 3600];
    }

    public function handle(BillingProcessor $processor): void
    {
        $event = WebhookEvent::query()->find($this->eventId);
        if (! $event || $event->status === 'processed') {
            return;
        }
        $event->increment('attempts');
        $payload = json_decode((string) $event->payload, true) ?: [];

        try {
            $result = $processor->handle($event->type, (array) ($payload['data'] ?? []));
            $event->update(['status' => $result === 'ignored' ? 'ignored' : 'processed', 'processed_at' => now(), 'error' => null]);
        } catch (Throwable $e) {
            $event->update(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 1000)]);
            throw $e;
        }
    }
}
