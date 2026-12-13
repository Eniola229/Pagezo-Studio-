<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\SubscriptionEvent;
use App\Notifications\Billing\BillingNotice;
use Illuminate\Console\Command;

/**
 * Emails customers before their paid period ends.
 *  - Plan set to END (cancel_at_period_end): "your plan ends on X, renew to keep it" at 7, 5, 3 and 1 days (config billing.expiry_reminder_days).
 *  - Plan that RENEWS by itself: "you will be charged on X" , yearly plans at billing.renewal_notice_days_yearly (default 7),
 *    monthly plans at billing.renewal_notice_days_monthly (default none, otherwise people get one every month).
 * Each reminder is sent once per billing period. If the scheduler was down for a while it sends the one that is due now, not all the missed ones.
 * (Trial endings are handled by billing:trial-reminders.)
 */
class SendExpiryReminders extends Command
{
    protected $signature = 'billing:expiry-reminders';

    protected $description = 'Email customers before their plan renews or ends.';

    public function handle(): int
    {
        $ending = $this->days('billing.expiry_reminder_days', [7, 5, 3, 1]);
        $yearly = $this->days('billing.renewal_notice_days_yearly', [7]);
        $monthly = $this->days('billing.renewal_notice_days_monthly', []);
        $max = max([0, ...$ending, ...$yearly, ...$monthly]);
        $sent = 0;

        Subscription::query()->with(['user', 'plan'])
            ->whereIn('status', ['active', 'cancel_at_period_end'])
            ->whereNotNull('current_period_end')
            ->whereBetween('current_period_end', [now(), now()->addDays($max)])
            ->get()
            ->each(function (Subscription $sub) use ($ending, $yearly, $monthly, &$sent) {
                if (! $sub->user || ! $sub->plan) {
                    return;
                }
                $willEnd = $sub->status === 'cancel_at_period_end';
                $days = $willEnd ? $ending : ($sub->period === 'yearly' ? $yearly : $monthly);
                $due = $this->dueBucket($days, ($sub->current_period_end->getTimestamp() - now()->getTimestamp()) / 3600);
                if ($due === null) {
                    return;
                }
                $periodEnd = $sub->current_period_end->format('Y-m-d');
                $already = SubscriptionEvent::query()->where('subscription_id', $sub->getKey())->where('type', 'expiry_reminder')->get()
                    ->contains(fn ($e) => ($e->data['period_end'] ?? null) === $periodEnd && ($e->data['days'] ?? null) === $due);
                if ($already) {
                    return;
                }

                $date = $sub->current_period_end->format('j M Y');
                $when = $due === 1 ? 'tomorrow' : "in $due days";
                if ($willEnd) {
                    $notice = new BillingNotice("Your Pagezo plan ends $when", [
                        "Your {$sub->plan->name} plan ends on $date, then your account moves to the Free plan.",
                        'Your files and purchased credits stay safe. If you want to keep your plan, you can resume it on your billing page before then.',
                    ], 'Keep my plan', app_route('app.billing'));
                } else {
                    $price = number_format(((int) $sub->usd_cents ?: (int) ($sub->amount_minor ?? 0)) / 100, 2);
                    $notice = new BillingNotice("Your Pagezo plan renews $when", [
                        "Your {$sub->plan->name} plan ({$sub->period}) renews on $date.",
                        "We will charge your saved card $price USD. To change or cancel, open your billing page before that date.",
                    ], 'Manage billing', app_route('app.billing'));
                }
                $sub->user->notify($notice);
                SubscriptionEvent::query()->create(['subscription_id' => $sub->getKey(), 'user_id' => $sub->user_id, 'type' => 'expiry_reminder', 'source' => 'scheduler',
                    'data' => ['period_end' => $periodEnd, 'days' => $due, 'kind' => $willEnd ? 'ending' : 'renewing'], 'created_at' => now()]);
                $sent++;
            });

        $this->info("Reminders sent: $sent");

        return self::SUCCESS;
    }

    /** @return list<int> ascending */
    private function days(string $key, array $default): array
    {
        $days = array_values(array_unique(array_filter(array_map('intval', (array) config($key, $default)), fn ($d) => $d > 0)));
        sort($days);

        return $days;
    }

    /** The smallest configured day-count that the remaining time already fits inside, or null when none applies yet. */
    private function dueBucket(array $days, float $hoursLeft): ?int
    {
        if ($hoursLeft < 0) {
            return null;
        }
        foreach ($days as $d) { // ascending, so 2.5 days left with [7,5,3,1] picks 3
            if ($hoursLeft <= $d * 24) {
                return $d;
            }
        }

        return null;
    }
}