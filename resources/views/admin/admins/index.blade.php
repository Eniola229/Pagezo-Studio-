@extends('layouts.admin')
@section('title', 'Admin team')
@section('content')
<div class="page-head"><div><h1>Admin team</h1><p class="muted">People who can sign in to this panel. Two-step verification is required for everyone.</p></div>
  <button type="button" class="btn btn--primary" data-modal-open="invite"><x-icon name="plus" :size="18" /> Invite admin</button></div>
<div class="table-wrap"><table class="table table--stack">
  <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Last sign-in</th><th>Actions</th></tr></thead><tbody>
  @foreach($admins as $a)
    <tr><td data-label="Name"><strong>{{ $a->name }}</strong>@if($a->getKey() === $me) <span class="badge">You</span>@endif<div class="small muted">{{ $a->email }}</div></td>
      <td data-label="Role">
        @if($a->getKey() !== $me)
          <form class="row g8" method="POST" action="{{ route('admin.admins.role', $a, false) }}">@csrf @method('PUT')
            <select class="select" style="min-height:36px" name="role" aria-label="Role">@foreach($roles as $r)<option @selected($a->roles->first()?->name === $r)>{{ $r }}</option>@endforeach</select>
            <button class="btn btn--sm btn--outline" type="submit">Save</button></form>
        @else{{ $a->roles->first()?->name }}@endif</td>
      <td data-label="Status"><span class="badge {{ $a->status === 'active' ? 'badge--ok' : 'badge--bad' }}">{{ ucfirst($a->status) }}</span>@if(! $a->two_factor_confirmed_at) <span class="badge badge--warn">No 2FA</span>@endif</td>
      <td data-label="Last sign-in">{{ $a->last_login_at?->diffForHumans() ?? 'Never' }}</td>
      <td data-label="Actions">@if($a->getKey() !== $me)
        <div class="row g8 wrap">
          @if($a->status === 'active')<button type="button" class="btn btn--sm btn--outline" data-modal-open="suspend-{{ $a->getKey() }}">Suspend</button>
          @else<form method="POST" action="{{ route('admin.admins.unsuspend', $a, false) }}">@csrf<button class="btn btn--sm btn--outline" type="submit">Reinstate</button></form>@endif
          <form method="POST" action="{{ route('admin.admins.reset-2fa', $a, false) }}" data-confirm="Reset two-step verification for {{ $a->name }}? They must set it up again.">@csrf<button class="btn btn--sm btn--ghost" type="submit">Reset 2FA</button></form>
          <form method="POST" action="{{ route('admin.admins.destroy', $a, false) }}" data-confirm="Remove {{ $a->name }} from the team?">@csrf @method('DELETE')<button class="btn btn--sm btn--ghost" type="submit" aria-label="Remove"><x-icon name="trash" :size="16" /></button></form>
        </div>@endif</td></tr>
  @endforeach
  </tbody></table></div>
@foreach($admins as $a)@if($a->getKey() !== $me)
<dialog class="modal" id="suspend-{{ $a->getKey() }}"><div class="modal__head"><h2 class="modal__title">Suspend {{ $a->name }}</h2><button type="button" class="btn btn--ghost btn--icon btn--sm" data-modal-close aria-label="Close"><x-icon name="x" /></button></div>
  <form class="modal__body" method="POST" action="{{ route('admin.admins.suspend', $a, false) }}">@csrf<x-field name="reason" type="textarea" label="Reason" required rows="3" /><button class="btn btn--danger" type="submit">Suspend</button></form></dialog>
@endif @endforeach

<h2 class="h3 mt48 mb16">Pending invitations</h2>
<div class="table-wrap"><table class="table table--stack"><thead><tr><th>Invitee</th><th>Role</th><th>Invited by</th><th>Expires</th><th></th></tr></thead><tbody>
  @forelse($invitations as $i)
    @php($state = $i->revoked_at ? 'Withdrawn' : ($i->expires_at->isPast() ? 'Expired' : 'Pending'))
    <tr><td data-label="Invitee"><strong>{{ $i->name }}</strong><div class="small muted">{{ $i->email }}</div></td><td data-label="Role">{{ $i->role_name }}</td><td data-label="Invited by">{{ $i->inviter?->name ?? '-' }}</td>
      <td data-label="Expires"><span class="badge {{ $state === 'Pending' ? 'badge--info' : '' }}">{{ $state }}</span> {{ $i->expires_at->diffForHumans() }}</td>
      <td>@if($state !== 'Withdrawn')<div class="row g8">
        <form method="POST" action="{{ route('admin.admins.invitations.resend', $i, false) }}">@csrf<button class="btn btn--sm btn--outline" type="submit">Resend</button></form>
        <form method="POST" action="{{ route('admin.admins.invitations.revoke', $i, false) }}" data-confirm="Withdraw this invitation?">@csrf @method('DELETE')<button class="btn btn--sm btn--ghost" type="submit">Withdraw</button></form></div>@endif</td></tr>
  @empty<tr><td colspan="5"><x-empty icon="mail" title="No pending invitations" /></td></tr>@endforelse
</tbody></table></div>
<dialog class="modal" id="invite"><div class="modal__head"><h2 class="modal__title">Invite an admin</h2><button type="button" class="btn btn--ghost btn--icon btn--sm" data-modal-close aria-label="Close"><x-icon name="x" /></button></div>
  <form class="modal__body" method="POST" action="{{ route('admin.admins.invite', [], false) }}">@csrf
    <x-field name="name" label="Full name" required /><x-field name="email" type="email" label="Email" required />
    <div class="field"><label class="label" for="inv-role">Role</label><select class="select" id="inv-role" name="role">@foreach($roles as $r)<option>{{ $r }}</option>@endforeach</select></div>
    <p class="hint mb16">They get an email with a one-time link and must set up two-step verification.</p>
    <button class="btn btn--primary" type="submit">Send invitation</button></form></dialog>
@endsection
