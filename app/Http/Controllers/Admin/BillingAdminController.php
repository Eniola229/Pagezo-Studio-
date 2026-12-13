<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessWebhookEvent;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Services\AuditLogger;
use App\Services\CreditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Payments, plans, webhooks, reports and customer credit tools. */
class BillingAdminController extends Controller
{
    public function __construct(private readonly AuditLogger $audit, private readonly CreditService $credits) {}

    // ---- Payments
    public function payments(Request $request): View
    {
        $rows = Payment::query()->with(['user', 'plan', 'pack'])
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('kind'), fn ($q, $k) => $q->where('kind', $k))
            ->when(trim((string) $request->query('q')), fn ($q, $s) => $q->whereHas('user', fn ($u) => $u->where('email', 'like', "%$s%")))
            ->latest('created_at')->paginate(25)->withQueryString();

        return view('admin.payments.index', ['rows' => $rows, 'f' => $request->only(['status', 'kind', 'q'])]);
    }

    public function payment(Payment $payment): View
    {
        return view('admin.payments.show', ['p' => $payment->load(['user', 'plan', 'pack', 'invoice'])]);
    }

    // ---- Plans
    public function plans(): View
    {
        return view('admin.plans.index', ['plans' => Plan::query()->withCount(['features'])->orderBy('sort')->get()]);
    }

    public function editPlan(Plan $plan): View
    {
        return view('admin.plans.edit', ['plan' => $plan, 'known' => $this->limitKeys()]);
    }

    /** limit key => [label, kind, hint] */
    private function limitKeys(): array
    {
        return [
            'watermark' => ['Watermark on exports', 'bool', ''], 'max_video_seconds' => ['Longest video (seconds)', 'int', ''], 'max_resolution' => ['Highest resolution (p)', 'int', ''],
            'concurrent_jobs' => ['Jobs at once', 'int', 'Held jobs running together. Empty = no cap.'], 'storage_gb' => ['Storage (GB)', 'int', ''],
            'window_hours' => ['Window length (hours)', 'int', 'Rolling window, 3 to 5 hours. Default 4.'], 'window_jobs' => ['Jobs per window', 'int', 'Empty = no cap.'],
            'window_credits' => ['Credits per window', 'int', ''], 'window_video_seconds' => ['Video seconds per window', 'int', ''], 'window_images' => ['Images per window', 'int', ''],
            'project_window_jobs' => ['Jobs per window, per project', 'int', ''], 'project_window_credits' => ['Credits per window, per project', 'int', ''],
        ];
    }

    public function updatePlan(Request $request, Plan $plan): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'], 'description' => ['nullable', 'string', 'max:500'], 'badge' => ['nullable', 'string', 'max:40'],
            'price_usd' => ['required', 'numeric', 'min:0', 'max:100000'], 'yearly_discount_percent' => ['required', 'integer', 'min:0', 'max:90'],
            'credits_per_period' => ['required', 'integer', 'min:0', 'max:10000000'], 'credits_one_time' => ['nullable', 'boolean'],
            'rollover' => ['required', 'in:none,partial,full'], 'rollover_percent' => ['nullable', 'integer', 'min:0', 'max:100'], 'trial_days' => ['required', 'integer', 'min:0', 'max:60'],
            'status' => ['required', 'in:active,hidden,archived'], 'sort' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'bachs_price_monthly_id' => ['nullable', 'string', 'max:120'], 'bachs_price_yearly_id' => ['nullable', 'string', 'max:120'],
            'bachs_notrial_monthly_id' => ['nullable', 'string', 'max:120'], 'bachs_notrial_yearly_id' => ['nullable', 'string', 'max:120'],
            'limit' => ['nullable', 'array'], 'limit.*' => ['nullable', 'string', 'max:20'],
        ]);
        $before = $plan->attributesToArray();
        $limits = $plan->limits ?? [];
        foreach ($this->limitKeys() as $key => [, $kind]) {
            $v = $data['limit'][$key] ?? null;
            if ($kind === 'bool') {
                $limits[$key] = (bool) $request->boolean("limit.$key");
            } elseif ($v === null || $v === '') {
                unset($limits[$key]);
            } else {
                $limits[$key] = (int) $v;
            }
        }
        $plan->fill(collect($data)->except(['price_usd', 'limit', 'credits_one_time'])->all());
        $plan->usd_monthly_cents = (int) round($data['price_usd'] * 100);
        $plan->credits_one_time = $request->boolean('credits_one_time');
        $plan->limits = $limits;
        $plan->save();
        $this->audit->logChange('plan.updated', $plan, $before);

        return back()->with('status', 'Plan saved. Changes apply to new purchases and renewals straight away.');
    }

    // ---- Webhooks
    public function webhooks(Request $request): View
    {
        return view('admin.webhooks.index', ['rows' => WebhookEvent::query()->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))->latest('created_at')->paginate(30)->withQueryString(), 'status' => $request->query('status')]);
    }

    public function retryWebhook(WebhookEvent $event): RedirectResponse
    {
        $event->update(['status' => 'received', 'error' => null]);
        ProcessWebhookEvent::dispatch($event->getKey())->onQueue('webhooks');
        $this->audit->log('webhook.retried', $event);

        return back()->with('status', 'Queued again. Make sure php artisan pagezo:work is running.');
    }

    // ---- Customer credits
    public function adjustCredits(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['amount' => ['required', 'integer', 'not_in:0', 'between:-1000000,1000000'], 'reason' => ['required', 'string', 'min:3', 'max:200'], 'bucket' => ['required', 'in:bonus,purchased,plan']]);
        $this->credits->adjust($user, (int) $data['amount'], $data['reason'], $data['bucket'], auth('admin')->id());
        $this->audit->log('credits.adjusted', $user, [], $data);

        return back()->with('status', 'Credits updated.');
    }

    // ---- Reports (first version)
    public function reports(Request $request): View
    {
        $days = in_array((int) $request->query('days'), [7, 30, 90, 365], true) ? (int) $request->query('days') : 30;
        $since = now()->subDays($days);
        $paid = Payment::query()->whereIn('status', ['succeeded', 'partially_refunded', 'refunded'])->where('paid_at', '>=', $since);

        return view('admin.reports.index', [
            'days' => $days,
            'revenue' => (int) (clone $paid)->sum('usd_cents'), 'refunds' => (int) Payment::query()->where('paid_at', '>=', $since)->whereIn('status', ['refunded', 'partially_refunded'])->count(),
            'byKind' => (clone $paid)->select('kind', DB::raw('count(*) as n'), DB::raw('sum(usd_cents) as usd'))->groupBy('kind')->get(),
            'byDay' => (clone $paid)->select(DB::raw('date(paid_at) as d'), DB::raw('sum(usd_cents) as usd'))->groupBy('d')->orderBy('d')->get(),
            'subs' => Subscription::query()->select('status', DB::raw('count(*) as n'))->groupBy('status')->pluck('n', 'status'),
            'newUsers' => User::query()->where('created_at', '>=', $since)->count(), 'verified' => User::query()->where('created_at', '>=', $since)->whereNotNull('email_verified_at')->count(),
            'failed' => Payment::query()->where('status', 'failed')->where('created_at', '>=', $since)->count(),
            'creditsSold' => (int) Payment::query()->where('paid_at', '>=', $since)->sum('credits_granted'),
            'creditsSpent' => (int) abs(\App\Models\CreditTransaction::query()->whereIn('type', ['reserve', 'release'])->where('created_at', '>=', $since)->sum('amount')),
        ]);
    }
}
