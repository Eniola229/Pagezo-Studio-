@extends('layouts.admin')
@section('title', 'Audit log')
@section('content')
<div class="page-head"><div><h1>Audit log</h1><p class="muted">Every sensitive action: who did it, when, and from where.</p></div></div>
<form class="row g12 wrap mb24" method="GET">
  <input class="input" style="max-width:280px" type="search" name="q" value="{{ $q }}" placeholder="Search action or person" aria-label="Search">
  <select class="select" style="max-width:160px" name="actor" aria-label="Actor"><option value="">Anyone</option>@foreach(['admin', 'user', 'system'] as $a)<option value="{{ $a }}" @selected($actor === $a)>{{ ucfirst($a) }}</option>@endforeach</select>
  <input class="input" style="max-width:170px" type="date" name="from" value="{{ $from }}" aria-label="From"><input class="input" style="max-width:170px" type="date" name="to" value="{{ $to }}" aria-label="To">
  <button class="btn btn--dark" type="submit">Filter</button>
</form>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>When</th><th>Who</th><th>Action</th><th>Subject</th><th>IP</th></tr></thead><tbody>
  @forelse($logs as $l)
    <tr><td data-label="When" class="nowrap">{{ $l->created_at->format('j M Y, H:i') }}</td><td data-label="Who">{{ $l->actor_label }}</td><td data-label="Action"><span class="mono">{{ $l->action }}</span></td>
      <td data-label="Subject">{{ $l->subject_type ? class_basename($l->subject_type) : '-' }}</td><td data-label="IP" class="mono">{{ $l->ip }}</td></tr>
  @empty<tr><td colspan="5"><x-empty icon="clipboard-list" title="No entries" /></td></tr>@endforelse
</tbody></table></div>
{{ $logs->links() }}
@endsection
