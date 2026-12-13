<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\SubscriptionEvent;
use App\Notifications\Billing\BillingNotice;
use Illuminate\Console\Command;

/** Emails trialing users 3 days and 1 day before the trial ends (days are configurable in config/billing.php). Each reminder is sent once. */
class SendTrialReminders extends Command
{
    protected $signature = 'billing:trial-reminders';

    protected $description = 'Send trial-ending reminder emails.';

    public function handle(): int
    {
        $sent = 0;
        foreach ((array) config('billing.reminder_days', [3, 1]) as $days) {
            $type = "trial_reminder_{$days}d";
            Subscription::query()->with(['user', 'plan'])->where('status', 'trialing')->whereNotNull('trial_ends_at')
                ->whereBetween('trial_ends_at', [now()->addDays($days - 1)->addHours(12), now()->addDays($days)->addHours(12)])
                ->get()
                ->each(function (Subscription $sub) use ($type, $days, &$sent) {
                    if (! $sub->user || ! $sub->plan) {
                        return;
                    }
                    if (SubscriptionEvent::query()->where('subscription_id', $sub->getKey())->where('type', $type)->exists()) {
                        return;
                    }
                    $sub->user->notify(new BillingNotice('Your Pagezo trial ends in '.$days.' '.($days === 1 ? 'day' : 'days'), [
                        'Your free trial of the '.$sub->plan->name.' plan ends on '.$sub->trial_ends_at->format('j M Y').'.',
                        'Your card is charged then unless you cancel before that date. You can cancel in one click from your billing page.',
                    ], 'Manage billing', app_route('app.billing')));
                    SubscriptionEvent::query()->create(['subscription_id' => $sub->getKey(), 'user_id' => $sub->user_id, 'type' => $type, 'source' => 'scheduler', 'created_at' => now()]);
                    $sent++;
                });
        }
        $this->info("Reminders sent: $sent");

        return self::SUCCESS;
    }
}