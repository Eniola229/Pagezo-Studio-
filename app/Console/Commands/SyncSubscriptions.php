<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\Billing\BillingProcessor;
use App\Services\Billing\Gateway;
use Illuminate\Console\Command;
use Throwable;

/**
 * The safety net behind the webhooks. Webhooks tell us when a plan renews or ends, but a webhook can be lost (server down, queue stopped).
 * Every hour this looks for subscriptions whose paid period has already ended and:
 *   1. asks Bachs what it currently thinks and applies that (so a missed renewal or cancellation catches up, credits included);
 *   2. if Bachs says the subscription no longer exists, marks it expired here, so the user really drops to the Free plan;
 *   3. if Bachs cannot be reached, leaves it alone and tries again next hour (an outage must never take paid access away).
 * Grace: config('billing.expiry_grace_days', 2) after the period end for normal subscriptions,
 *        config('billing.past_due_grace_days', 14) for past_due ones (Bachs is still retrying the card, and it tells us when it gives up).
 */
class SyncSubscriptions extends Command
{
    protected $signature = 'billing:sync-subscriptions {--dry-run : Only list what would be checked}';

    protected $description = 'Reconcile subscriptions whose period has ended and expire the ones that really lapsed.';

    public function handle(Gateway $gateway, BillingProcessor $processor): int
    {
        $grace = (int) config('billing.expiry_grace_days', 2);
        $pastDueGrace = (int) config('billing.past_due_grace_days', 14);
        $dry = (bool) $this->option('dry-run');
        $reconciled = $expired = $skipped = 0;

        $candidates = Subscription::query()->with(['user', 'plan'])
            ->whereIn('status', ['active', 'trialing', 'past_due', 'cancel_at_period_end'])
            ->whereNotNull('current_period_end')
            ->where('current_period_end', '<', now()->subDays($grace))
            ->orderBy('current_period_end')
            ->get();

        foreach ($candidates as $sub) {
            if ($sub->status === 'past_due' && $sub->current_period_end->gt(now()->subDays($pastDueGrace))) {
                continue; // still inside the card-retry window
            }
            if ($dry) {
                $this->line("[dry-run] {$sub->getKey()} {$sub->status} ended {$sub->current_period_end->toDateTimeString()}");

                continue;
            }
            if (! $sub->bachs_subscription_id) {
                $processor->expireLocally($sub, 'no_provider_id');
                $expired++;

                continue;
            }

            try {
                $remote = $gateway->fetchSubscription($sub);
            } catch (Throwable $e) {
                report($e); // Bachs unreachable or erroring: do not touch the subscription, retry next run
                $skipped++;

                continue;
            }

            try {
                if ($remote === null) {
                    $processor->expireLocally($sub, 'not_found_at_provider');
                    $expired++;
                } else {
                    $processor->reconcile($sub, $remote);
                    $reconciled++;
                }
            } catch (Throwable $e) {
                report($e);
                $skipped++;
            }
        }

        $this->info("Checked: {$candidates->count()}  reconciled: $reconciled  expired: $expired  skipped: $skipped");

        return self::SUCCESS;
    }
}