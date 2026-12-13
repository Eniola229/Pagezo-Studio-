@extends('layouts.admin')
@section('title', 'Plans')
@section('content')
<div class="page-head"><div><h1>Plans</h1><p class="muted">Prices are in US dollars. Features per plan are in the Feature manager.</p></div></div>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Plan</th><th>Monthly</th><th>Credits</th><th>Trial</th><th>Bachs monthly</th><th>Bachs yearly</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($plans as $p)
<tr><td data-label="Plan"><strong>{{ $p->name }}</strong></td><td data-label="Monthly">${{ number_format($p->usd_monthly_cents / 100, 2) }}</td><td data-label="Credits">{{ number_format($p->credits_per_period) }}</td><td data-label="Trial">{{ $p->trial_days ?: '-' }}</td>
<td data-label="Bachs monthly">@if($p->usd_monthly_cents == 0)n/a@else<span class="badge {{ $p->bachs_price_monthly_id ? 'badge--ok' : 'badge--warn' }}">{{ $p->bachs_price_monthly_id ?: 'not set' }}</span>@endif</td>
<td data-label="Bachs yearly">@if($p->usd_monthly_cents == 0)n/a@else<span class="badge {{ $p->bachs_price_yearly_id ? 'badge--ok' : 'badge--warn' }}">{{ $p->bachs_price_yearly_id ?: 'not set' }}</span>@endif</td>
<td data-label="Status">{{ $p->status }}</td><td><a class="btn btn--ghost btn--sm" href="{{ route('admin.plans.edit', $p, false) }}">Edit</a></td></tr>
@endforeach
</tbody></table></div>
@endsection
