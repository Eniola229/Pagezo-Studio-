@extends('layouts.admin')
@section('title', 'Support')
@section('content')
<div class="page-head"><div><h1>Support inbox</h1><p class="muted">Conversations from the live chat panel.</p></div></div>
<div class="row between wrap g12 mb24">
  <div class="seg">
    <a href="{{ route('admin.support.index', [], false) }}" class="{{ ! $status ? 'is-active' : '' }}">Needs reply</a>
    @foreach(['open', 'pending', 'resolved', 'closed'] as $s)<a href="{{ route('admin.support.index', ['status' => $s], false) }}" class="{{ $status === $s ? 'is-active' : '' }}">{{ ucfirst($s) }} ({{ $counts[$s] ?? 0 }})</a>@endforeach
  </div>
  <a class="btn btn--sm {{ $mine ? 'btn--dark' : 'btn--outline' }}" href="{{ route('admin.support.index', array_filter(['status' => $status, 'mine' => $mine ? null : 1]), false) }}">Assigned to me</a>
</div>
<div class="table-wrap"><table class="table table--stack">
  <thead><tr><th>Subject</th><th>Customer</th><th>Status</th><th>Assigned</th><th>Last message</th></tr></thead><tbody>
  @forelse($tickets as $t)
    <tr><td data-label="Subject"><a class="row-link" href="{{ route('admin.support.show', $t, false) }}">{{ $t->subject }}</a> @if($t->admin_unread)<span class="badge badge--coral">{{ $t->admin_unread }} new</span>@endif</td>
      <td data-label="Customer">{{ $t->user?->name ?? 'Guest' }}<div class="small muted">{{ $t->user?->email }}</div></td>
      <td data-label="Status"><span class="badge">{{ ucfirst($t->status) }}</span></td>
      <td data-label="Assigned">{{ $t->assignedAdmin?->name ?? '-' }}</td>
      <td data-label="Last message">{{ $t->last_message_at?->diffForHumans() }}</td></tr>
  @empty<tr><td colspan="5"><x-empty icon="life-buoy" title="Nothing waiting" text="New conversations appear here." /></td></tr>@endforelse
  </tbody></table></div>
{{ $tickets->links() }}
@endsection
