@extends('layouts.admin')
@section('title', 'Tracking')
@section('content')
<div class="page-head"><div><h1>Ad tracking</h1><p class="muted">Server-side only: events are sent from our servers to X, Meta and TikTok. There are no browser pixels. Keys live in the .env file. Customers who opted out are never sent.</p></div></div>
<form method="POST" action="{{ route('admin.tracking.update', [], false) }}" class="stack g16">@csrf @method('PUT')
@foreach($platforms as $key => $p)
<div class="card stack g12">
  <div class="row between wrap"><h2 class="h3">{{ $p['name'] }}</h2>
    <div class="row g8"><span class="badge {{ $p['configured'] ? 'badge--ok' : 'badge--warn' }}">{{ $p['configured'] ? 'Keys found in .env' : 'Keys missing in .env' }}</span>
    <label class="row g8"><span class="switch"><input type="checkbox" name="platform[{{ $key }}][enabled]" value="1" @checked($p['enabled']) aria-label="Send to {{ $p['name'] }}"><span></span></span> Send events</label></div></div>
  <div class="row g16 wrap">@foreach($p['events'] as $e => $ev)<label class="row g8"><input type="checkbox" name="platform[{{ $key }}][events][{{ $e }}]" value="1" @checked($ev['on'])> {{ $ev['label'] }}</label>@endforeach</div>
  <div class="grid cols-2">
    <div class="field"><label class="label" for="rm_{{ $key }}">Regions</label><select class="select" id="rm_{{ $key }}" name="platform[{{ $key }}][region_mode]"><option value="all" @selected($p['region_mode']==='all')>All countries</option><option value="only" @selected($p['region_mode']==='only')>Only these countries</option><option value="except" @selected($p['region_mode']==='except')>All except these countries</option></select></div>
    <div class="field"><label class="label" for="rg_{{ $key }}">Country codes</label><input class="input" id="rg_{{ $key }}" name="platform[{{ $key }}][regions]" value="{{ $p['regions'] }}" placeholder="NG,GH,KE"></div>
  </div>
  <p class="small muted">Sent {{ $p['counts']['sent'] ?? 0 }} &middot; waiting {{ $p['counts']['queued'] ?? 0 }} &middot; failed {{ $p['counts']['failed'] ?? 0 }} &middot; skipped {{ $p['counts']['skipped'] ?? 0 }}</p>
</div>
@endforeach
<div><button class="btn btn--primary" type="submit">Save</button></div>
</form>

<h2 class="h2 mt24 mb16">Send a test event</h2>
<form method="POST" action="{{ route('admin.tracking.test', [], false) }}" class="card row g12 wrap">@csrf
  <select class="select" style="max-width:180px" name="platform" aria-label="Platform"><option value="meta">Meta</option><option value="tiktok">TikTok</option><option value="x">X</option></select>
  <input class="input" style="max-width:280px" type="email" name="email" placeholder="test email" required aria-label="Email">
  <button class="btn btn--outline" type="submit">Send test purchase</button>
  <p class="hint" style="flex-basis:100%">For Meta, set META_TEST_EVENT_CODE in .env first so it shows under Test events. Remove it before going live.</p>
</form>

<h2 class="h2 mt24 mb16">Recent events</h2>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>When</th><th>Platform</th><th>Event</th><th>Status</th><th>Note</th></tr></thead><tbody>
@forelse($recent as $r)<tr><td data-label="When">{{ $r->created_at->format('j M H:i') }}</td><td data-label="Platform">{{ $r->platform }}</td><td data-label="Event">{{ $r->event }}</td><td data-label="Status">{{ $r->status }}</td><td data-label="Note">{{ $r->skip_reason ?: (is_array($r->response) ? \Illuminate\Support\Str::limit(json_encode($r->response), 90) : '') }}</td></tr>
@empty<tr><td colspan="5"><x-empty icon="activity" title="No events yet" /></td></tr>@endforelse
</tbody></table></div>
@endsection
