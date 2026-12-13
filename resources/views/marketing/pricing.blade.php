@extends('layouts.marketing')
@section('title', setting('seo.pricing.title', __('Pricing')))
@section('description', setting('seo.pricing.description', __('Simple plans with free credits to start. Prices shown in your currency, with a discount for yearly billing.')))
@section('canonical', site_url('/pricing'))

@php
  $audience = ['free' => 'individual', 'starter' => 'individual', 'pro' => 'all', 'business' => 'business'];
  $discount = (int) ($plans->max('yearly_discount_percent') ?? 0);
@endphp

@section('content')
<div data-pricing>
<section class="hero">
  <div class="container">
    <div class="hero__inner">
      <span class="eyebrow"><x-icon name="coins" :size="16" /> {{ __('Pricing') }}</span>
      <h1 class="display" style="font-size:clamp(2.2rem,6vw,4.2rem)">{{ __('Plans that grow with you') }}</h1>
      <p class="lead" style="max-width:640px">{{ __('Start free. Upgrade when you need more credits, longer videos or team seats. Cancel any time.') }}</p>
      <div class="pricing-toggles">
        <div class="seg" role="group" aria-label="{{ __('Audience') }}">
          <button type="button" data-audience="individual" aria-pressed="true">{{ __('For individuals') }}</button>
          <button type="button" data-audience="business" aria-pressed="false">{{ __('For businesses') }}</button>
        </div>
        <div class="seg" role="group" aria-label="{{ __('Billing period') }}">
          <button type="button" data-period="monthly" aria-pressed="true">{{ __('Monthly') }}</button>
          <button type="button" data-period="yearly" aria-pressed="false">{{ __('Yearly') }} @if($discount)<span class="save-pill">{{ __('Save :n%', ['n' => $discount]) }}</span>@endif</button>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="plans">
      @foreach($plans as $plan)
        <div class="plan {{ $plan->badge ? 'plan--featured' : '' }}" data-plan-audience="{{ $audience[$plan->slug] ?? 'all' }}">
          @if($plan->badge)<span class="badge badge--coral plan__badge">{{ $plan->badge }}</span>@endif
          <div><h2 class="h3">{{ $plan->name }}</h2><p class="small muted mt8">{{ $plan->description }}</p></div>
          @if($plan->usd_monthly_cents === 0)
            <div class="plan__price"><span class="plan__amount">{{ __('Free') }}</span></div>
            <p class="small muted">{{ __('No card needed') }}</p>
          @else
            <div data-show-period="monthly">
              <div class="plan__price"><span class="plan__amount">{{ money($plan->usd_monthly_cents) }}</span><span class="muted">/ {{ __('month') }}</span></div>
              <p class="small muted">{{ __('Billed monthly') }}</p>
            </div>
            <div data-show-period="yearly" hidden>
              <div class="plan__price"><span class="plan__amount">{{ money($plan->usdYearlyMonthlyCents()) }}</span><span class="muted">/ {{ __('month') }}</span><span class="plan__strike">{{ money($plan->usd_monthly_cents) }}</span></div>
              <p class="small muted">{{ __('Billed :amount per year', ['amount' => money($plan->usdYearlyTotalCents())]) }}</p>
            </div>
          @endif
          <p class="strong">{{ number_format($plan->credits_per_period) }} {{ $plan->credits_one_time ? __('credits to start') : __('credits per month') }}</p>
          <ul class="plan__feats">
            @if($plan->trial_days)<li><x-icon name="check" :size="16" /> {{ __(':n day free trial', ['n' => $plan->trial_days]) }}</li>@endif
            <li><x-icon name="check" :size="16" /> {{ __('Videos up to :n seconds', ['n' => $plan->limit('max_video_seconds', 10)]) }}</li>
            <li><x-icon name="check" :size="16" /> {{ $plan->limit('max_resolution', 720) }}p {{ __('exports') }}</li>
            <li><x-icon name="check" :size="16" /> {{ $plan->limit('storage_gb', 1) }} GB {{ __('storage') }}</li>
            <li><x-icon name="{{ $plan->limit('watermark') ? 'minus' : 'check' }}" :size="16" /> {{ $plan->limit('watermark') ? __('Pagezo watermark') : __('No watermark') }}</li>
            @if($plan->rollover !== 'none')<li><x-icon name="check" :size="16" /> {{ $plan->rollover === 'full' ? __('Unused credits roll over') : __(':n% of unused credits roll over', ['n' => $plan->rollover_percent]) }}</li>@endif
          </ul>
          <a class="btn {{ $plan->badge ? 'btn--primary' : 'btn--outline' }}" href="{{ app_route('register') }}">{{ $plan->usd_monthly_cents === 0 ? __('Start free') : __('Choose :plan', ['plan' => $plan->name]) }}</a>
        </div>
      @endforeach
    </div>
    <p class="center small muted mt24">{{ __('Prices are shown in :currency and converted from US dollars at a daily rate. The amount you are charged is confirmed at checkout.', ['currency' => $pz['currency']]) }}</p>
  </div>
</section>

@if($packs->isNotEmpty())
<section class="section--tight">
  <div class="container">
    <div class="panel tone-butter">
      <div class="section-head"><h2 class="h1">{{ __('Need more credits?') }}</h2><p class="lead">{{ __('Top up any time. Credit packs never expire while your account is active.') }}</p></div>
      <div class="packs">
        @foreach($packs as $pack)
          <div class="pack">
            @if($pack->badge)<span class="badge badge--coral" style="align-self:flex-start">{{ $pack->badge }}</span>@endif
            <strong class="h3">{{ $pack->name }}</strong>
            <span class="plan__amount" style="font-size:2rem">{{ number_format($pack->totalCredits()) }}</span>
            <span class="small muted">{{ __('credits') }}@if($pack->bonus_credits) ({{ __(':n bonus', ['n' => number_format($pack->bonus_credits)]) }})@endif</span>
            @php($pq = app(\App\Services\Billing\PricingService::class)->quote($pack))
            <span class="strong mt8">@if($pq['display']['old'])<s class="muted plan__strike">{{ $pq['display']['old'] }}</s> @endif{{ $pq['display']['price'] }}@if($pq['display']['badge']) <span class="badge badge--ok">{{ $pq['display']['badge'] }}</span>@endif</span>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
@endif

<section class="section">
  <div class="container">
    <div class="section-head"><h2 class="h1">{{ __('Compare plans') }}</h2></div>
    <div class="compare"><div class="compare__scroll">
      <table>
        <thead><tr><th scope="col"><span class="sr-only">{{ __('Feature') }}</span></th>@foreach($plans as $plan)<th scope="col">{{ $plan->name }}<div class="small muted" style="font-weight:500">{{ $plan->usd_monthly_cents === 0 ? __('Free') : money($plan->usd_monthly_cents).' / '.__('month') }}</div></th>@endforeach</tr></thead>
        <tbody>
          <tr class="grp"><th colspan="{{ $plans->count() + 1 }}" scope="colgroup">{{ __('Usage') }}</th></tr>
          <tr><th scope="row">{{ __('Credits') }}</th>@foreach($plans as $plan)<td>{{ number_format($plan->credits_per_period) }}@if($plan->credits_one_time) <span class="small muted">({{ __('one time') }})</span>@endif</td>@endforeach</tr>
          <tr><th scope="row">{{ __('Longest video') }}</th>@foreach($plans as $plan)<td>{{ $plan->limit('max_video_seconds', 10) }} {{ __('sec') }}</td>@endforeach</tr>
          <tr><th scope="row">{{ __('Resolution') }}</th>@foreach($plans as $plan)<td>{{ $plan->limit('max_resolution', 720) }}p</td>@endforeach</tr>
          <tr><th scope="row">{{ __('Jobs at the same time') }}</th>@foreach($plans as $plan)<td>{{ $plan->limit('concurrent_jobs', 1) }}</td>@endforeach</tr>
          <tr><th scope="row">{{ __('Storage') }}</th>@foreach($plans as $plan)<td>{{ $plan->limit('storage_gb', 1) }} GB</td>@endforeach</tr>
          @foreach($groups as $group => $features)
            <tr class="grp"><th colspan="{{ $plans->count() + 1 }}" scope="colgroup">{{ $group }}</th></tr>
            @foreach($features as $feature)
              <tr>
                <th scope="row">{{ $feature->name }}@if($feature->description)<div class="small muted">{{ $feature->description }}</div>@endif</th>
                @foreach($plans as $plan)
                  @php($v = $matrix[$feature->getKey()][$plan->getKey()] ?? null)
                  <td>
                    @if($v === null)<span class="no"><x-icon name="minus" :size="18" /><span class="sr-only">{{ __('Not included') }}</span></span>
                    @elseif($v === true)<span class="yes"><x-icon name="check" :size="18" /><span class="sr-only">{{ __('Included') }}</span></span>
                    @else<span>{{ number_format($v) }}</span>@endif
                  </td>
                @endforeach
              </tr>
            @endforeach
          @endforeach
        </tbody>
      </table>
    </div></div>
  </div>
</section>

@if($faqs->isNotEmpty())
<section class="section">
  <div class="container faq-layout">
    <div class="faq-layout__head"><h2 class="h1">{{ __('Pricing questions') }}</h2><p class="lead mt16">{{ __('Still unsure which plan fits? Talk to us.') }}</p><a class="btn btn--dark mt24" href="{{ route('contact') }}">{{ __('Contact us') }}</a></div>
    <div class="faq">@foreach($faqs as $f)<details><summary>{{ $f->question }} <x-icon name="chevron-down" :size="20" /></summary><div class="faq__a">{{ $f->answer }}</div></details>@endforeach</div>
  </div>
</section>
@endif
</div>
@endsection
