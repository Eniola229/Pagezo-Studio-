<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\CreditPack;
use App\Models\Invoice;
use App\Models\Plan;
use App\Services\Billing\BillingException;
use App\Services\Billing\BillingService;
use App\Services\Billing\PricingService;
use App\Services\CreditService;
use App\Services\PlanLimits;
use App\Services\PlanResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class BillingController extends Controller
{
    public function __construct(private readonly BillingService $billing, private readonly PricingService $pricing, private readonly PlanResolver $plans, private readonly CreditService $credits) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $sub = $this->plans->subscriptionFor($user);
        $plans = Plan::query()->where('status', 'active')->where('usd_monthly_cents', '>', 0)->orderBy('sort')->get();
        $packs = CreditPack::query()->where('active', true)->orderBy('sort')->get();

        return view('app.billing', [
            'plan' => $this->plans->planFor($user), 'sub' => $sub, 'plans' => $plans, 'packs' => $packs,
            'quotes' => $packs->mapWithKeys(fn ($p) => [$p->getKey() => $this->pricing->quote($p, 'monthly', null, $user)]),
            'planQuotes' => $plans->mapWithKeys(fn ($p) => [$p->getKey() => ['monthly' => $this->pricing->quote($p, 'monthly', null, $user, 'USD'), 'yearly' => $this->pricing->quote($p, 'yearly', null, $user, 'USD')]]),
            'buckets' => $this->credits->buckets($user), 'ledger' => $this->credits->ledger($user, 20),
            'invoices' => Invoice::query()->where('user_id', $user->getKey())->latest('issued_at')->limit(24)->get(),
            'watermark' => app(PlanLimits::class)->watermark($user), 'status' => $request->query('checkout'),
        ]);
    }

    public function buyPack(Request $request, CreditPack $pack): RedirectResponse
    {
        $request->validate(['code' => ['nullable', 'string', 'max:60']]);
        try {
            return redirect()->away($this->billing->checkoutPack($request->user(), $pack, $request->input('code')));
        } catch (BillingException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e); // the provider's raw error stays in the log, never on screen

            return back()->with('error', __('We could not start checkout. Please try again in a moment.'));
        }
    }

    public function subscribe(Request $request, Plan $plan): RedirectResponse
    {
        $data = $request->validate(['period' => ['required', 'in:monthly,yearly']]);
        $user = $request->user();
        try {
            $sub = $this->plans->subscriptionFor($user);
            if ($sub && $sub->grantsAccess() && $sub->bachs_subscription_id) {
                $this->billing->changePlan($sub, $plan, $data['period']);

                return back()->with('success', __('Your plan change was sent. It shows here as soon as the payment provider confirms it.'));
            }

            return redirect()->away($this->billing->checkoutPlan($user, $plan, $data['period']));
        } catch (BillingException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', __('We could not start checkout. Please try again in a moment.'));
        }
    }

    public function cancel(Request $request): RedirectResponse
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:120'], 'when' => ['required', 'in:period_end,now']]);
        $sub = $this->plans->subscriptionFor($request->user());
        if (! $sub || ! $sub->bachs_subscription_id) {
            return back()->with('error', __('There is no active subscription to cancel.'));
        }
        try {
            $this->billing->cancel($sub, $data['when'] === 'period_end', $data['reason'] ?? null);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', __('We could not cancel right now. Please try again in a moment.'));
        }

        return back()->with('success', __('Cancellation requested. This page updates when it is confirmed.'));
    }

    public function portal(Request $request): RedirectResponse
    {
        $url = $this->billing->portalUrl($request->user());

        return $url ? redirect()->away($url) : back()->with('error', __('The card portal is not available yet.'));
    }

    public function profile(Request $request): RedirectResponse
    {
        $data = $request->validate(['billing_name' => ['nullable', 'string', 'max:160'], 'billing_address' => ['nullable', 'string', 'max:500'], 'billing_tax_id' => ['nullable', 'string', 'max:60']]);
        $request->user()->update($data);

        return back()->with('success', __('Billing details saved. They appear on new invoices.'));
    }

    public function invoice(Request $request, Invoice $invoice): View
    {
        abort_unless($invoice->user_id === $request->user()->getKey(), 404);

        return view('app.invoice', ['invoice' => $invoice]);
    }
}