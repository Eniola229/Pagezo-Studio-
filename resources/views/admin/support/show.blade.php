@extends('layouts.admin')
@section('title', $ticket->subject)
@section('content')
<div class="page-head"><div><a class="small muted" href="{{ route('admin.support.index', [], false) }}">Support inbox</a><h1>{{ $ticket->subject }}</h1>
  <p class="muted">{{ $ticket->user?->name ?? 'Guest' }} {{ $ticket->user ? '('.$ticket->user->email.')' : '' }}</p></div><span class="badge">{{ ucfirst($ticket->status) }}</span></div>
<div class="grid" style="grid-template-columns:minmax(0,2fr) minmax(0,1fr);align-items:start">
  <div class="stack g16">
    <div class="card"><div class="sw-msgs">
      @foreach($ticket->messages as $m)
        <div class="sw-msg {{ $m->author_type === 'admin' ? 'sw-msg--me' : 'sw-msg--staff' }}" @if($m->internal) style="outline:2px dashed var(--warn)" @endif>
          {{ $m->body }}<small>{{ $m->author_type === 'admin' ? ($authors[$m->author_id] ?? 'Team') : ($ticket->user?->name ?? 'Customer') }}{{ $m->internal ? ' - internal note' : '' }} - {{ $m->created_at->format('j M, H:i') }}</small></div>
      @endforeach</div></div>
    <form class="card" method="POST" action="{{ route('admin.support.reply', $ticket, false) }}">@csrf
      @if($canned->isNotEmpty())<details class="mb16"><summary class="small strong" style="cursor:pointer">Saved replies ({{ $canned->count() }})</summary>
        @foreach($canned as $c)<div class="card card--flat mt8"><strong class="small">{{ $c->title }}</strong><p class="small mt8" style="white-space:pre-wrap">{{ $c->body }}</p><button type="button" class="btn btn--sm btn--outline mt8" data-copy="{{ $c->body }}" data-copied="Copied. Paste it into your reply.">Copy</button></div>@endforeach</details>@endif
      <x-field name="body" type="textarea" label="Reply" required rows="5" />
      <div class="row between wrap g12"><div class="row g16 wrap">
        <label class="check"><input type="checkbox" name="internal" value="1"> <span>Internal note (not sent)</span></label>
        <label class="check"><input type="checkbox" name="resolve" value="1"> <span>Mark resolved</span></label></div>
        <button class="btn btn--primary" type="submit"><x-icon name="send" :size="18" /> Send</button></div>
    </form>
  </div>
  <div class="stack g16">
    <form class="card" method="POST" action="{{ route('admin.support.status', $ticket, false) }}">@csrf
      <label class="label" for="st">Status</label><select class="select mb16" id="st" name="status">@foreach($statuses as $s)<option value="{{ $s }}" @selected($ticket->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
      <button class="btn btn--outline btn--block" type="submit">Update status</button></form>
    <form class="card" method="POST" action="{{ route('admin.support.assign', $ticket, false) }}">@csrf
      <label class="label" for="as">Assigned to</label><select class="select mb16" id="as" name="admin_id"><option value="">Unassigned</option>@foreach($team as $a)<option value="{{ $a->id }}" @selected($ticket->assigned_admin_id === $a->id)>{{ $a->name }}</option>@endforeach</select>
      <button class="btn btn--outline btn--block" type="submit">Assign</button></form>
    @if($ticket->user)<a class="btn btn--ghost btn--block" href="{{ route('admin.customers.show', $ticket->user, false) }}">View customer</a>@endif
  </div>
</div>
@endsection
