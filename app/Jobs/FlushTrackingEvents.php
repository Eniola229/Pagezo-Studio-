<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\TrackingEvent;
use App\Services\Tracking\Drivers\Driver;
use App\Services\Tracking\Drivers\MetaDriver;
use App\Services\Tracking\Drivers\TikTokDriver;
use App\Services\Tracking\Drivers\XDriver;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/** Sends queued tracking events to each platform in batches, with retries. Scheduled every minute. */
class FlushTrackingEvents implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        $this->onQueue('tracking');
    }

    public static function driver(string $platform): Driver
    {
        return match ($platform) {
            'meta' => new MetaDriver, 'tiktok' => new TikTokDriver, 'x' => new XDriver,
        };
    }

    public function handle(): void
    {
        $max = (int) config('tracking.max_attempts', 5);
        foreach (['meta', 'tiktok', 'x'] as $platform) {
            $driver = self::driver($platform);
            $batch = (int) config("tracking.platforms.$platform.batch", 100);
            if (! $driver->configured()) {
                continue;
            }
            TrackingEvent::query()->where('platform', $platform)->where('status', 'queued')->orderBy('created_at')->limit(1000)->get()->chunk($batch)->each(function ($chunk) use ($driver, $max) {
                try {
                    $results = $driver->send($chunk);
                } catch (\Throwable $e) {
                    $results = $chunk->mapWithKeys(fn ($r) => [$r->getKey() => ['ok' => false, 'retry' => true, 'response' => $e->getMessage()]])->all();
                }
                foreach ($chunk as $row) {
                    $r = $results[$row->getKey()] ?? ['ok' => false, 'retry' => true, 'response' => 'no result'];
                    $attempts = $row->attempts + 1;
                    $row->update([
                        'attempts' => $attempts, 'response' => is_array($r['response']) ? $r['response'] : ['message' => $r['response']],
                        'status' => $r['ok'] ? 'sent' : ($r['retry'] && $attempts < $max ? 'queued' : 'failed'), 'sent_at' => $r['ok'] ? now() : null,
                    ]);
                }
            });
        }
    }
}
