@extends('layouts.admin')
@section('title', 'Home')
@section('content')
<div class="page-head"><div><h1>Welcome back, {{ \Illuminate\Support\Str::of($admin->name)->before(' ') }}</h1><p class="muted">Here is what is happening on {{ $brand['name'] }}.</p></div></div>
<div class="stats">
  <div class="stat"><small>Customers</small><strong>{{ number_format($stats['customers']) }}</strong><span class="small muted">{{ $stats['new_week'] }} new this week</span></div>
  <div class="stat"><small>Open conversations</small><strong>{{ number_format($stats['open_tickets']) }}</strong><span class="small muted">{{ $stats['unread_tickets'] }} unread</span></div>
  <div class="stat"><small>Site media filled</small><strong>{{ $stats['slots_filled'] }} / {{ $stats['slots'] }}</strong><span class="small muted"><a href="{{ route('admin.site-media.index', [], false) }}">Upload images and videos</a></span></div>
  <div class="stat"><small>Setup items left</small><strong>{{ $stats['todo'] }}</strong><span class="small muted"><a href="{{ route('admin.setup', [], false) }}">Open checklist</a></span></div>
</div>
<div class="grid cols-2">
  <div class="card"><h2 class="h3 mb16">Quick links</h2>
    <div class="stack g8">
      @can('media.manage')<a class="link-arrow" href="{{ route('admin.site-media.index', [], false) }}"><x-icon name="image" :size="18" /> Change website images and videos</a>@endcan
      @can('branding.manage')<a class="link-arrow" href="{{ route('admin.settings.branding', [], false) }}"><x-icon name="palette" :size="18" /> Logo and favicon</a>@endcan
      @can('support.reply')<a class="link-arrow" href="{{ route('admin.support.index', [], false) }}"><x-icon name="life-buoy" :size="18" /> Support inbox</a>@endcan
      @can('admins.manage')<a class="link-arrow" href="{{ route('admin.admins.index', [], false) }}"><x-icon name="shield" :size="18" /> Invite an admin</a>@endcan
    </div></div>
  <div class="card"><h2 class="h3 mb16">Recent activity</h2>
    @forelse($recent as $l)
      <div class="check-item"><span class="check-item__status"><x-icon name="clock" :size="14" /></span><div class="grow"><strong class="small">{{ $l->action }}</strong><div class="small muted">{{ $l->actor_label }} - {{ $l->created_at->diffForHumans() }}</div></div></div>
    @empty
      <p class="small muted">Nothing yet.</p>
    @endforelse
  </div>
</div>
@endsection
