@extends('layouts.admin')
@section('title', 'Payments')
@section('content')
<div class="page-head"><div><h1>Payments</h1><p class="muted">Every payment with the original price, the amount charged and the USD equivalent.</p></div></div>
<form class="row g12 wrap mb24" method="GET">
  <input class="input" style="max-width:300px" type="search" name="q" value="{{ $f['q'] ?? '' }}" placeholder="Customer email" aria-label="Customer email">
  <select class="select" style="max-width:180px" name="status" aria-label="Status"><option value="">Any status</option>@foreach(['open','succeeded','failed','refunded','partially_refunded'] as $s)<option value="{{ $s }}" @selected(($f['status'] ?? '') === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
  <select class="select" style="max-width:160px" name="kind" aria-label="Type"><option value="">Plans and packs</option><option value="plan" @selected(($f['kind'] ?? '') === 'plan')>Plans</option><option value="pack" @selected(($f['kind'] ?? '') === 'pack')>Packs</option></select>
  <button class="btn btn--dark" type="submit">Filter</button>
</form>
@php($m = app(\App\Services\CurrencyService::class)->money())
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Date</th><th>Customer</th><th>For</th><th>Charged</th><th>USD</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($rows as $p)
<tr><td data-label="Date">{{ $p->created_at->format('j M Y H:i') }}</td><td data-label="Customer">{{ $p->user->email ?? '-' }}</td>
  <td data-label="For">{{ $p->kind === 'plan' ? ($p->plan->name ?? 'Plan') : ($p->pack->name ?? 'Pack') }}</td>
  <td data-label="Charged">{{ $m->format((int) $p->charged_amount_minor, $p->charged_currency) }}</td><td data-label="USD">${{ number_format($p->usd_cents / 100, 2) }}</td>
  <td data-label="Status"><span class="badge {{ $p->status === 'succeeded' ? 'badge--ok' : (in_array($p->status, ['failed','refunded']) ? 'badge--bad' : 'badge--warn') }}">{{ str_replace('_',' ',$p->status) }}</span></td>
  <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.payments.show', $p, false) }}">View</a></td></tr>
@empty<tr><td colspan="7"><x-empty icon="credit-card" title="No payments yet" /></td></tr>@endforelse
</tbody></table></div>
{{ $rows->links() }}
@endsection
