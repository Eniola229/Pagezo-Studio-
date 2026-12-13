@extends('layouts.admin')
@section('title', 'Feature manager')
@section('content')
<div class="page-head"><div><h1>Feature manager</h1><p class="muted">Which plans get which tools, pause a tool without deploying, and give one customer special access. A pause always beats an override.</p></div></div>

<form method="POST" action="{{ route('admin.features.matrix', [], false) }}">@csrf @method('PUT')
<div class="table-wrap"><table class="table"><thead><tr><th>Feature</th>@foreach($plans as $p)<th>{{ $p->name }}</th>@endforeach</tr></thead><tbody>
@foreach($groups as $group => $items)
  <tr><td colspan="{{ $plans->count() + 1 }}"><strong class="eyebrow">{{ $group }}</strong></td></tr>
  @foreach($items as $f)
  <tr><td>{{ $f->name }} @if($f->status !== 'active')<span class="badge badge--warn">{{ $f->status }}</span>@endif<br><span class="muted small">{{ $f->key }}</span></td>
    @foreach($plans as $p)
      @php($c = $cells[$f->getKey()][$p->getKey()] ?? ['enabled' => false, 'limit' => null])
      <td><label class="switch"><input type="checkbox" name="on[{{ $f->getKey() }}][{{ $p->getKey() }}]" value="1" @checked($c['enabled']) aria-label="{{ $f->name }} on {{ $p->name }}"><span></span></label>
        <input class="input" style="max-width:80px;min-height:34px;margin-top:6px" type="number" min="0" name="limit[{{ $f->getKey() }}][{{ $p->getKey() }}]" value="{{ $c['limit'] }}" placeholder="limit" aria-label="Limit for {{ $f->name }} on {{ $p->name }}"></td>
    @endforeach</tr>
  @endforeach
@endforeach
</tbody></table></div>
<p class="hint mt8">The number is an optional limit (for example batch size or brand kits). Empty means no limit.</p>
<div class="mt16"><button class="btn btn--primary" type="submit">Save matrix</button></div>
</form>

<h2 class="h2 mt24 mb16">Pause or retire a tool for everyone</h2>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Feature</th><th>State</th><th>Message shown</th><th>Resume at</th><th></th></tr></thead><tbody>
@foreach($allFeatures as $f)
<tr>
  <td data-label="Feature">{{ $f->name }}</td>
  <td data-label="State"><select class="select" form="st_{{ $f->getKey() }}" name="status" aria-label="State"><option value="active" @selected($f->status==='active')>Active</option><option value="paused" @selected($f->status==='paused')>Paused</option><option value="retired" @selected($f->status==='retired')>Retired</option></select></td>
  <td data-label="Message"><input class="input" form="st_{{ $f->getKey() }}" name="pause_message" value="{{ $f->pause_message }}" maxlength="255" aria-label="Message"></td>
  <td data-label="Resume at"><input class="input" form="st_{{ $f->getKey() }}" name="resume_at" value="{{ optional($f->resume_at)->format('Y-m-d H:i') }}" placeholder="YYYY-MM-DD HH:MM" aria-label="Resume at"></td>
  <td><form id="st_{{ $f->getKey() }}" method="POST" action="{{ route('admin.features.status', $f, false) }}">@csrf @method('PUT')<button class="btn btn--outline btn--sm" type="submit">Apply</button></form></td></tr>
@endforeach
</tbody></table></div>

<h2 class="h2 mt24 mb16">Scoped pauses</h2>
<form method="POST" action="{{ route('admin.features.pauses.add', [], false) }}" class="card stack g12">@csrf
  <div class="grid cols-2">
    <div class="field"><label class="label" for="pf">Feature</label><select class="select" id="pf" name="feature_id">@foreach($allFeatures as $f)<option value="{{ $f->getKey() }}">{{ $f->name }}</option>@endforeach</select></div>
    <div class="field"><label class="label" for="ps">Applies to</label><select class="select" id="ps" name="scope"><option value="all">Everyone</option><option value="plan">One plan (slug)</option><option value="country">One country (code)</option><option value="user">One customer (email)</option></select></div>
    <x-field name="scope_value" label="Plan slug, country code or customer email" placeholder="pro, NG or name@email.com" />
    <x-field name="resume_at" label="Resume at (optional)" placeholder="YYYY-MM-DD HH:MM" />
  </div>
  <x-field name="message" label="Message customers see" placeholder="Voice cloning is paused while we upgrade it." />
  <div><button class="btn btn--primary btn--sm" type="submit">Add pause</button></div>
</form>
@if($pauses->isNotEmpty())<div class="table-wrap mt16"><table class="table"><thead><tr><th>Feature</th><th>Scope</th><th>Message</th><th>Resumes</th><th></th></tr></thead><tbody>
@foreach($pauses as $x)<tr><td>{{ $x->feature->name ?? '-' }}</td><td>{{ $x->scope }} {{ $x->scope_value }}</td><td>{{ $x->message }}</td><td>{{ $x->resume_at ?? 'manual' }}</td>
  <td><form method="POST" action="{{ route('admin.features.pauses.remove', $x, false) }}">@csrf @method('DELETE')<button class="btn btn--ghost btn--sm" type="submit">Lift</button></form></td></tr>@endforeach
</tbody></table></div>@endif

<h2 class="h2 mt24 mb16">Customer overrides</h2>
<form method="POST" action="{{ route('admin.features.overrides.add', [], false) }}" class="card stack g12">@csrf
  <div class="grid cols-2">
    <x-field name="email" type="email" label="Customer email" required />
    <div class="field"><label class="label" for="of">Feature</label><select class="select" id="of" name="feature_id">@foreach($allFeatures as $f)<option value="{{ $f->getKey() }}">{{ $f->name }}</option>@endforeach</select></div>
    <div class="field"><label class="label" for="oe">Access</label><select class="select" id="oe" name="enabled"><option value="1">Give access</option><option value="0">Block access</option></select></div>
    <x-field name="limit_value" type="number" min="0" label="Limit (optional)" />
    <x-field name="expires_at" label="Expires (optional)" placeholder="YYYY-MM-DD HH:MM" />
    <x-field name="reason" label="Reason (optional)" />
  </div>
  <div><button class="btn btn--primary btn--sm" type="submit">Save override</button></div>
</form>
@if($overrides->isNotEmpty())<div class="table-wrap mt16"><table class="table"><thead><tr><th>Customer</th><th>Feature</th><th>Access</th><th>Expires</th><th></th></tr></thead><tbody>
@foreach($overrides as $o)<tr><td>{{ $o->user->email ?? '-' }}</td><td>{{ $o->feature->name ?? '-' }}</td><td>{{ $o->enabled ? 'Allowed' : 'Blocked' }}</td><td>{{ $o->expires_at ?? 'never' }}</td>
  <td><form method="POST" action="{{ route('admin.features.overrides.remove', $o, false) }}">@csrf @method('DELETE')<button class="btn btn--ghost btn--sm" type="submit">Remove</button></form></td></tr>@endforeach
</tbody></table></div>@endif
@endsection
