@extends('layouts.admin')
@section('title', 'Reports')
@section('content')
<div class="page-head"><div><h1>Reports</h1><p class="muted">A first version: revenue, subscriptions, sign-ups and credits. Amounts are in USD.</p></div>
  <form method="GET"><select class="select" name="days" aria-label="Period">@foreach([7,30,90,365] as $d)<option value="{{ $d }}" @selected($days===$d)>Last {{ $d }} days</option>@endforeach</select> <button class="btn btn--dark btn--sm" type="submit">Show</button></form></div>
<div class="stats">
  <div class="stat"><span class="muted small">Revenue</span><strong class="h2">${{ number_format($revenue / 100, 2) }}</strong></div>
  <div class="stat"><span class="muted small">New customers</span><strong class="h2">{{ number_format($newUsers) }}</strong><span class="small muted">{{ $verified }} verified</span></div>
  <div class="stat"><span class="muted small">Credits sold</span><strong class="h2">{{ number_format($creditsSold) }}</strong></div>
  <div class="stat"><span class="muted small">Credits used</span><strong class="h2">{{ number_format($creditsSpent) }}</strong></div>
  <div class="stat"><span class="muted small">Refunds</span><strong class="h2">{{ $refunds }}</strong></div>
  <div class="stat"><span class="muted small">Failed payments</span><strong class="h2">{{ $failed }}</strong></div>
</div>
<div class="grid cols-2 mt24">
  <div class="card"><h2 class="h3 mb16">Revenue by type</h2>@forelse($byKind as $k)<div class="row between small"><span>{{ $k->kind === 'plan' ? 'Subscriptions' : 'Credit packs' }} ({{ $k->n }})</span><strong>${{ number_format($k->usd / 100, 2) }}</strong></div>@empty<p class="muted">No payments in this period.</p>@endforelse</div>
  <div class="card"><h2 class="h3 mb16">Subscriptions now</h2>@forelse($subs as $status => $n)<div class="row between small"><span>{{ str_replace('_',' ',$status) }}</span><strong>{{ $n }}</strong></div>@empty<p class="muted">No subscriptions yet.</p>@endforelse</div>
</div>
<div class="card mt24"><h2 class="h3 mb16">Revenue per day</h2>
@forelse($byDay as $d)<div class="row between small"><span>{{ $d->d }}</span><strong>${{ number_format($d->usd / 100, 2) }}</strong></div>@empty<p class="muted">Nothing yet.</p>@endforelse</div>
@endsection
