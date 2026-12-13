@extends('layouts.admin')
@section('title', 'Edit '.$plan->name)
@section('content')
<div class="page-head"><div><a class="small muted" href="{{ route('admin.plans.index', [], false) }}">Plans</a><h1>{{ $plan->name }}</h1></div></div>
<form method="POST" action="{{ route('admin.plans.update', $plan, false) }}" class="stack g16">@csrf @method('PUT')
<div class="card stack g12"><h2 class="h3">Basics</h2>
  <x-field name="name" label="Name" :value="$plan->name" required />
  <x-field name="description" label="Description" :value="$plan->description" />
  <x-field name="badge" label="Badge (for example Most popular)" :value="$plan->badge" />
  <div class="grid cols-2"><x-field name="price_usd" label="Monthly price (USD)" type="number" step="0.01" min="0" :value="number_format($plan->usd_monthly_cents / 100, 2, '.', '')" required />
  <x-field name="yearly_discount_percent" label="Yearly discount (%)" type="number" min="0" max="90" :value="$plan->yearly_discount_percent" required /></div>
  <div class="grid cols-2"><x-field name="status" label="Status" :value="$plan->status" hint="active, hidden or archived" required /><x-field name="sort" label="Sort order" type="number" :value="$plan->sort" /></div>
</div>
<div class="card stack g12"><h2 class="h3">Credits</h2>
  <div class="grid cols-2"><x-field name="credits_per_period" label="Credits per period" type="number" min="0" :value="$plan->credits_per_period" required />
  <x-field name="trial_days" label="Free trial (days)" type="number" min="0" max="60" :value="$plan->trial_days" hint="Must match the trial set on the Bachs product." required /></div>
  <label class="row g8"><input type="checkbox" name="credits_one_time" value="1" @checked($plan->credits_one_time)> Credits are given once (like the Free plan), not every period</label>
  <div class="grid cols-2"><div class="field"><label class="label" for="rollover">Unused credits at renewal</label><select class="select" id="rollover" name="rollover">@foreach(['none' => 'Do not roll over', 'partial' => 'Roll over part', 'full' => 'Roll over all'] as $k => $l)<option value="{{ $k }}" @selected($plan->rollover === $k)>{{ $l }}</option>@endforeach</select></div>
  <x-field name="rollover_percent" label="Part that rolls over (%)" type="number" min="0" max="100" :value="$plan->rollover_percent" /></div>
</div>
<div class="card stack g12"><h2 class="h3">Limits</h2><p class="hint">Leave a number empty for no cap. The window is rolling (the last 3 to 5 hours), not a calendar day.</p>
  <div class="grid cols-2">
  @foreach($known as $key => [$label, $kind, $hint])
    @if($kind === 'bool')<label class="row g8"><input type="checkbox" name="limit[{{ $key }}]" value="1" @checked($plan->limit($key))> {{ $label }}</label>
    @else<x-field :name="'limit['.$key.']'" :label="$label" type="number" min="0" :value="$plan->limit($key)" :hint="$hint ?: null" />@endif
  @endforeach
  </div></div>
@if($plan->usd_monthly_cents > 0)
<div class="card stack g12"><h2 class="h3">Bachs products</h2>
  <p class="hint">Bachs has one product per billing cycle. Create a monthly and a yearly recurring product in USD, then paste the IDs. Use the no-trial products only if you want people who already used their trial to skip the trial (Bachs trials are set on the product).</p>
  <div class="grid cols-2"><x-field name="bachs_price_monthly_id" label="Monthly product ID" :value="$plan->bachs_price_monthly_id" placeholder="prod_..." /><x-field name="bachs_price_yearly_id" label="Yearly product ID" :value="$plan->bachs_price_yearly_id" placeholder="prod_..." />
  <x-field name="bachs_notrial_monthly_id" label="Monthly, no trial (optional)" :value="$plan->bachs_notrial_monthly_id" /><x-field name="bachs_notrial_yearly_id" label="Yearly, no trial (optional)" :value="$plan->bachs_notrial_yearly_id" /></div></div>
@else<input type="hidden" name="bachs_price_monthly_id" value=""><input type="hidden" name="bachs_price_yearly_id" value="">@endif
<div><button class="btn btn--primary" type="submit">Save plan</button></div>
</form>
@endsection
