@extends('layouts.admin')
@section('title', 'Currency')
@section('content')
<div class="page-head"><div><h1>Currency</h1><p class="muted">Prices are set in US dollars and shown in the visitor's currency. Rates refresh every day.</p></div>
  <form method="POST" action="{{ route('admin.settings.currency.refresh', [], false) }}">@csrf<button class="btn btn--outline" type="submit"><x-icon name="refresh" :size="18" /> Refresh rates now</button></form></div>
@if($stale)<div class="alert alert--warning"><x-icon name="alert-triangle" /><div>Rates are older than {{ $staleHours }} hours or missing. The estimated starting rates are in use until a refresh succeeds.</div></div>
@else<p class="small muted mb16">Rates last updated {{ $latest->diffForHumans() }}.</p>@endif
<form method="POST" action="{{ route('admin.settings.currency.update', [], false) }}">@csrf @method('PUT')
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>On</th><th>Currency</th><th>Rate (per 1 USD)</th><th>Source</th><th>Round to</th></tr></thead><tbody>
  @foreach($currencies as $c)
    @php($r = $rates[$c->code] ?? null)
    <tr><td data-label="On"><label class="switch"><input type="checkbox" name="enabled[]" value="{{ $c->code }}" @checked($c->enabled) @disabled($c->code === 'USD') aria-label="Enable {{ $c->code }}"><span></span></label></td>
      <td data-label="Currency"><strong>{{ $c->code }}</strong> <span class="muted small">{{ $c->name }} ({{ $c->symbol }})</span></td>
      <td data-label="Rate">@if($c->code === 'USD')1@else<input class="input" style="max-width:160px;min-height:38px" name="rate[{{ $c->code }}]" value="{{ $r ? rtrim(rtrim(number_format((float) $r->rate, 6, '.', ''), '0'), '.') : '' }}" inputmode="decimal" aria-label="Rate for {{ $c->code }}">@endif</td>
      <td data-label="Source"><span class="badge {{ ($r->source ?? '') === 'manual' ? 'badge--warn' : '' }}">{{ $r->source ?? '-' }}</span></td>
      <td data-label="Round to"><input class="input" style="max-width:110px;min-height:38px" type="number" min="0" name="step[{{ $c->code }}]" value="{{ $c->rounding_step }}" aria-label="Rounding step for {{ $c->code }}"></td></tr>
  @endforeach
</tbody></table></div>
<p class="hint mt8">Round to is in whole currency units (for example 50 rounds NGN prices to the nearest 50 naira). Use 0 for exact conversion. A manual rate stays until the next daily refresh replaces it.</p>
<div class="mt24"><button class="btn btn--primary" type="submit">Save</button></div>
</form>
@endsection
