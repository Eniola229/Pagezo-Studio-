<?php

use App\Jobs\QueueHeartbeat;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Schedule::call(fn () => Cache::put('heartbeat.scheduler', now()->timestamp, now()->addDay()))->everyMinute()->name('heartbeat.scheduler');
Schedule::job(new QueueHeartbeat)->everyFiveMinutes();
Schedule::command('currency:sync-rates')->dailyAt('02:00')->withoutOverlapping();
Schedule::command('uploads:purge')->dailyAt('03:00')->withoutOverlapping();
Schedule::command('admin:purge-invitations')->dailyAt('03:30');
Schedule::command('queue:prune-failed --hours=168')->daily();
Schedule::command('model:prune')->daily();
Schedule::job(new \App\Jobs\FlushTrackingEvents)->everyMinute();
Schedule::command('billing:trial-reminders')->dailyAt('09:00')->withoutOverlapping();
Schedule::command('billing:sync-subscriptions')->hourly()->withoutOverlapping(30)->onOneServer();
Schedule::command('billing:expiry-reminders')->dailyAt('09:30')->withoutOverlapping()->onOneServer();