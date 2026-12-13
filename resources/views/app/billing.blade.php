@extends('layouts.app')
@section('title', __('Billing'))
@section('content')
@php($user = auth()->user())
@php($bucketNames = ['plan' => __('Plan credits'), 'bonus' => __('Bonus credits'), 'purchased' => __('Purchased credits')])
<div class="page-head"><div><h1>{{ __('Billing') }}</h1></div></div>
<div class="subnav-layout">
  @include('app.settings._nav')
  <div class="stack g16">
    @if($status === 'success')
      <div class="alert alert--success"><x-icon name="check-circle" /><div>{{ __('Thank you. Your payment is being confirmed and your credits appear here in a moment.') }}</div></div>
    @elseif($status === 'cancelled')
      <div class="alert alert--info"><x-icon name="info" /><div>{{ __('Checkout was cancelled. You were not charged.') }}</div></div>
    @endif
    @if($sub && $sub->status === 'past_due')
      <div class="alert alert--error"><x-icon name="alert-triangle" /><div>{{ __('Your last payment failed. Please update your card to keep your plan. If it keeps failing, your account moves to the Free plan; your files and purchased credits stay safe.') }}
        <a class="btn btn--sm btn--primary" href="{{ route('app.billing.portal', [], false) }}">{{ __('Update card') }}</a></div></div>
    @endif
    @if($sub && $sub->status === 'cancel_at_period_end')
      <div class="alert alert--info"><x-icon name="info" /><div>{{ __('Your plan ends on :d and then moves to Free.', ['d' => optional($sub->current_period_end)->format('j M Y')]) }}</div></div>
    @endif
    @if($sub && $sub->status === 'trialing')
      <div class="alert alert--info"><x-icon name="info" /><div>{{ __('Your free trial ends on :d. You are charged then unless you cancel first.', ['d' => optional($sub->trial_ends_at)->format('j M Y')]) }}</div></div>
    @endif

    <div class="card">
      <div class="row between wrap g16">
        <div><span class="muted small">{{ __('Current plan') }}</span><div class="h3">{{ $plan->name ?? __('Free') }}</div>
          @if($sub && $sub->current_period_end)<span class="muted small">{{ __('Renews or ends :d', ['d' => $sub->current_period_end->format('j M Y')]) }}</span>@endif</div>
        <div><span class="muted small">{{ __('Credits') }}</span><div class="h3">{{ number_format($user->creditBalance()) }}</div></div>
        <div class="row g8 wrap">
          @if($sub && $sub->bachs_subscription_id)<a class="btn btn--outline" href="{{ route('app.billing.portal', [], false) }}">{{ __('Manage card') }}</a>@endif
        </div>
      </div>
      <div class="divider-text"></div>
      <div class="row g16 wrap">
        @foreach($bucketNames as $k => $label)
          <div><span class="muted small">{{ $label }}</span><div><strong>{{ number_format($buckets[$k] ?? 0) }}</strong></div></div>
        @endforeach
      </div>
      @if($watermark)<p class="hint mt8">{{ __('Exports on the Free plan carry a small Pagezo watermark. Any paid plan removes it.') }}</p>@endif
    </div>

    <div class="card">
      <h2 class="card__title">{{ __('Plans') }}</h2>
      <p class="hint">{{ __('Subscriptions are charged in US dollars by card.') }}</p>
      <div class="auto-grid">
        @foreach($plans as $p)
          @php($q = $planQuotes[$p->getKey()])
          <div class="panel stack g8">
            <div class="row between"><strong>{{ $p->name }}</strong>@if($plan && $plan->getKey() === $p->getKey())<span class="badge badge--ok">{{ __('Current') }}</span>@elseif($p->badge)<span class="badge">{{ $p->badge }}</span>@endif</div>
            <div>
              @if($q['monthly']['display']['old'])<s class="muted">{{ $q['monthly']['display']['old'] }}</s>@endif
              <span class="h3">{{ $q['monthly']['display']['price'] }}</span> <span class="muted small">/ {{ __('month') }}</span>
              @if($q['monthly']['display']['badge'])<span class="badge badge--ok">{{ $q['monthly']['display']['badge'] }}</span>@endif
            </div>
            <span class="muted small">{{ number_format($p->credits_per_period) }} {{ __('credits per period') }}@if($p->trial_days > 0 && ! $user->trial_used_at) &middot; {{ $p->trial_days }} {{ __('day free trial') }}@endif</span>
            <div class="row g8 wrap">
              <form method="post" action="{{ route('app.billing.plan', $p, false) }}">@csrf<input type="hidden" name="period" value="monthly"><button class="btn btn--primary btn--sm" type="submit">{{ __('Monthly') }}</button></form>
              <form method="post" action="{{ route('app.billing.plan', $p, false) }}">@csrf<input type="hidden" name="period" value="yearly"><button class="btn btn--outline btn--sm" type="submit">{{ __('Yearly') }} ({{ $q['yearly']['display']['price'] }})</button></form>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="card">
      <h2 class="card__title">{{ __('Credit packs') }}</h2>
      <p class="hint">{{ __('Purchased credits never expire and are kept if you change plan.') }}</p>
      <div class="auto-grid">
        @foreach($packs as $pk)
          @php($q = $quotes[$pk->getKey()])
          <form method="post" action="{{ route('app.billing.pack', $pk, false) }}" class="panel stack g8">@csrf
            <div class="row between"><strong>{{ $pk->name }}</strong>@if($pk->badge)<span class="badge">{{ $pk->badge }}</span>@endif</div>
            <div>@if($q['display']['old'])<s class="muted">{{ $q['display']['old'] }}</s>@endif <span class="h3">{{ $q['display']['price'] }}</span>
              @if($q['display']['badge'])<span class="badge badge--ok">{{ $q['display']['badge'] }}</span>@endif</div>
            <span class="muted small">{{ number_format($pk->credits) }} @if($pk->bonus_credits)+ {{ number_format($pk->bonus_credits) }} {{ __('bonus') }}@endif {{ __('credits') }}</span>
            <input class="input" name="code" placeholder="{{ __('Promo code (optional)') }}" maxlength="60" autocomplete="off">
            <button class="btn btn--primary btn--sm" type="submit">{{ __('Buy') }}</button>
          </form>
        @endforeach
      </div>
    </div>

    @if($sub && in_array($sub->status, ['trialing', 'active', 'past_due']))
    <details class="card">
      <summary><strong>{{ __('Cancel subscription') }}</strong></summary>
      <form method="post" action="{{ route('app.billing.cancel', [], false) }}" class="stack g8 mt8">@csrf
        <p class="hint">{{ __('You keep your files and purchased credits. Other options: pick a cheaper plan above, or cancel at the end of the period and keep everything until then.') }}</p>
        <select class="select" name="reason">
          <option value="">{{ __('Why are you leaving? (optional)') }}</option>
          @foreach(['Too expensive', 'Missing a feature', 'Not using it enough', 'Quality was not good enough', 'Switching to another tool', 'Other'] as $r)<option>{{ $r }}</option>@endforeach
        </select>
        <select class="select" name="when"><option value="period_end">{{ __('Cancel at the end of the period (recommended)') }}</option><option value="now">{{ __('Cancel immediately') }}</option></select>
        <button class="btn btn--danger btn--sm" type="submit">{{ __('Cancel subscription') }}</button>
      </form>
    </details>
    @endif

    <div class="card">
      <h2 class="card__title">{{ __('Billing details') }}</h2>
      <form method="post" action="{{ route('app.billing.profile', [], false) }}" class="stack g8">@csrf @method('PUT')
        <x-field name="billing_name" :label="__('Name or company on invoices')" :value="$user->billing_name" />
        <x-field name="billing_address" type="textarea" :label="__('Address')" :value="$user->billing_address" />
        <x-field name="billing_tax_id" :label="__('Tax ID (optional)')" :value="$user->billing_tax_id" />
        <div><button class="btn btn--primary btn--sm" type="submit">{{ __('Save') }}</button></div>
      </form>
    </div>

    <div class="card">
      <h2 class="card__title">{{ __('Invoices') }}</h2>
      @if($invoices->isEmpty())<p class="muted">{{ __('No invoices yet.') }}</p>@else
      <div class="table-wrap"><table class="table"><thead><tr><th>{{ __('Number') }}</th><th>{{ __('Date') }}</th><th>{{ __('Amount') }}</th><th></th></tr></thead><tbody>
        @foreach($invoices as $inv)<tr><td>{{ $inv->number }}</td><td>{{ $inv->issued_at->format('j M Y') }}</td><td>{{ app(\App\Services\CurrencyService::class)->money()->format($inv->amount_minor, $inv->currency) }}</td>
          <td><a class="btn btn--ghost btn--sm" href="{{ route('app.billing.invoice', $inv, false) }}" target="_blank" rel="noopener">{{ __('View') }}</a></td></tr>@endforeach
      </tbody></table></div>@endif
    </div>

    <div class="card">
      <h2 class="card__title">{{ __('Credit history') }}</h2>
      @if($ledger->isEmpty())<p class="muted">{{ __('No credit activity yet.') }}</p>@else
      <div class="table-wrap"><table class="table"><thead><tr><th>{{ __('Date') }}</th><th>{{ __('What') }}</th><th>{{ __('Credits') }}</th><th>{{ __('Balance') }}</th></tr></thead><tbody>
        @foreach($ledger as $row)<tr><td>{{ $row->created_at->format('j M, H:i') }}</td><td>{{ $row->reason }}</td><td>{{ $row->amount > 0 ? '+' : '' }}{{ $row->amount }}</td><td>{{ $row->balance_after }}</td></tr>@endforeach
      </tbody></table></div>@endif
    </div>
  </div>
</div>
@endsection
