@extends('layouts.admin')
@section('title', 'Customers')
@section('content')
<div class="page-head"><div><h1>Customers</h1><p class="muted">{{ number_format($users->total()) }} total</p></div></div>
<form class="row g12 wrap mb24" method="GET">
  <input class="input" style="max-width:320px" type="search" name="q" value="{{ $q }}" placeholder="Search name or email" aria-label="Search">
  <select class="select" style="max-width:180px" name="status" aria-label="Status"><option value="">Any status</option><option value="active" @selected($status === 'active')>Active</option><option value="suspended" @selected($status === 'suspended')>Suspended</option></select>
  <select class="select" style="max-width:200px" name="verified" aria-label="Email"><option value="">Any email state</option><option value="yes" @selected($verified === 'yes')>Verified</option><option value="no" @selected($verified === 'no')>Not verified</option></select>
  <button class="btn btn--dark" type="submit">Filter</button>
</form>
<div class="table-wrap"><table class="table table--stack">
  <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Joined</th><th></th></tr></thead>
  <tbody>
  @forelse($users as $u)
    <tr><td data-label="Name"><a class="row-link" href="{{ route('admin.customers.show', $u, false) }}">{{ $u->name }}</a></td>
      <td data-label="Email">{{ $u->email }} @unless($u->email_verified_at)<span class="badge badge--warn">Unverified</span>@endunless</td>
      <td data-label="Status"><span class="badge {{ $u->status === 'active' ? 'badge--ok' : 'badge--bad' }}">{{ ucfirst($u->status) }}</span></td>
      <td data-label="Joined">{{ $u->created_at->format('j M Y') }}</td>
      <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.customers.show', $u, false) }}">View</a></td></tr>
  @empty
    <tr><td colspan="5"><x-empty icon="users" title="No customers found" /></td></tr>
  @endforelse
  </tbody></table></div>
{{ $users->links() }}
@endsection
