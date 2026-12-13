@extends('layouts.admin')
@section('title', $user->name)
@section('content')
<div class="page-head"><div><a class="small muted" href="{{ route('admin.customers.index', [], false) }}">Customers</a><h1>{{ $user->name }}</h1><p class="muted">{{ $user->email }}</p></div>
  <span class="badge {{ $user->status === 'active' ? 'badge--ok' : 'badge--bad' }}">{{ ucfirst($user->status) }}</span></div>
<div class="grid cols-2">
  <div class="card"><h2 class="h3 mb16">Account</h2>
    <dl class="stack g8 small">
      <div class="row between"><dt class="muted">Joined</dt><dd>{{ $user->created_at->format('j M Y, H:i') }}</dd></div>
      <div class="row between"><dt class="muted">Email verified</dt><dd>{{ $user->email_verified_at ? $user->email_verified_at->format('j M Y') : 'No' }}</dd></div>
      <div class="row between"><dt class="muted">Two-factor</dt><dd>{{ $user->hasTwoFactor() ? 'On' : 'Off' }}</dd></div>
      <div class="row between"><dt class="muted">Country</dt><dd>{{ $user->country ?: '-' }}</dd></div>
      <div class="row between"><dt class="muted">Language / currency</dt><dd>{{ $user->locale ?: '-' }} / {{ $user->display_currency ?: '-' }}</dd></div>
      <div class="row between"><dt class="muted">Files</dt><dd>{{ $files }}</dd></div>
    </dl>
    @if($user->status === 'suspended')<div class="alert alert--error mt16"><x-icon name="alert-triangle" /><div><strong>Suspended</strong><p class="small">{{ $user->suspended_reason }}</p></div></div>@endif
  </div>
  <div class="card"><h2 class="h3 mb16">Actions</h2>
    @if($canSuspend)
      <div class="stack g12">
        @if($user->status === 'active')
          <button type="button" class="btn btn--danger" data-modal-open="suspend"><x-icon name="lock" :size="18" /> Suspend account</button>
        @else
          <form method="POST" action="{{ route('admin.customers.unsuspend', $user, false) }}">@csrf<button class="btn btn--primary" type="submit">Reinstate account</button></form>
        @endif
        <form method="POST" action="{{ route('admin.customers.sign-out', $user, false) }}" data-confirm="Sign this customer out everywhere?">@csrf<button class="btn btn--outline" type="submit"><x-icon name="log-out" :size="18" /> Sign out everywhere</button></form>
      </div>
    @else<p class="small muted">You can view customers but not change them.</p>@endif
  </div>
</div>
<div class="card mt24"><h2 class="h3 mb16">Support conversations</h2>
  @forelse($tickets as $t)<div class="check-item"><div class="grow"><a class="row-link" href="{{ route('admin.support.show', $t, false) }}">{{ $t->subject }}</a><div class="small muted">{{ $t->last_message_at?->diffForHumans() }}</div></div><span class="badge">{{ ucfirst($t->status) }}</span></div>
  @empty<p class="small muted">No conversations.</p>@endforelse
</div>
@if($canSuspend)
<dialog class="modal" id="suspend"><div class="modal__head"><h2 class="modal__title">Suspend {{ $user->name }}</h2><button type="button" class="btn btn--ghost btn--icon btn--sm" data-modal-close aria-label="Close"><x-icon name="x" /></button></div>
  <form class="modal__body" method="POST" action="{{ route('admin.customers.suspend', $user, false) }}">@csrf
    <p class="small muted mb16">They will be signed out and emailed this reason.</p>
    <x-field name="reason" type="textarea" label="Reason" required rows="4" />
    <button class="btn btn--danger" type="submit">Suspend</button></form></dialog>
@endif
<div class="grid cols-2 mt24">
  <div class="card"><h2 class="h3 mb16">Plan and credits</h2>
    <dl class="stack g8 small">
      <div class="row between"><dt class="muted">Plan</dt><dd>{{ $plan->name ?? 'Free' }}@if($sub) ({{ str_replace('_',' ',$sub->status) }})@endif</dd></div>
      <div class="row between"><dt class="muted">Plan credits</dt><dd>{{ number_format($buckets['plan'] ?? 0) }}</dd></div>
      <div class="row between"><dt class="muted">Bonus credits</dt><dd>{{ number_format($buckets['bonus'] ?? 0) }}</dd></div>
      <div class="row between"><dt class="muted">Purchased credits</dt><dd>{{ number_format($buckets['purchased'] ?? 0) }}</dd></div>
      <div class="row between"><dt class="muted">Ad tracking</dt><dd>{{ $user->tracking_opt_out ? 'Opted out' : 'Allowed' }}</dd></div>
    </dl>
    @if($canManage)
    <form method="POST" action="{{ route('admin.customers.credits', $user, false) }}" class="stack g8 mt16">@csrf
      <div class="row g8 wrap"><input class="input" style="max-width:140px" type="number" name="amount" placeholder="+50 or -20" required aria-label="Credits to add or remove">
        <select class="select" style="max-width:160px" name="bucket" aria-label="Bucket"><option value="bonus">Bonus</option><option value="purchased">Purchased</option><option value="plan">Plan</option></select></div>
      <input class="input" name="reason" placeholder="Reason (kept in the ledger and audit log)" required minlength="3" maxlength="200" aria-label="Reason">
      <div><button class="btn btn--primary btn--sm" type="submit">Apply</button></div>
    </form>@endif
  </div>
  <div class="card"><h2 class="h3 mb16">Recent payments</h2>
    @forelse($payments as $p)<div class="row between small"><a href="{{ route('admin.payments.show', $p, false) }}">{{ $p->created_at->format('j M Y') }} &middot; {{ $p->kind }}</a><span>${{ number_format($p->usd_cents / 100, 2) }} &middot; {{ str_replace('_',' ',$p->status) }}</span></div>@empty<p class="muted small">No payments.</p>@endforelse
  </div>
</div>
<div class="card mt24"><h2 class="h3 mb16">Credit ledger</h2>
  <div class="table-wrap"><table class="table"><thead><tr><th>When</th><th>What</th><th>Bucket</th><th>Credits</th><th>Balance</th></tr></thead><tbody>
  @forelse($ledger as $r)<tr><td>{{ $r->created_at->format('j M H:i') }}</td><td>{{ $r->reason }}</td><td>{{ $r->bucket }}</td><td>{{ $r->amount > 0 ? '+' : '' }}{{ $r->amount }}</td><td>{{ $r->balance_after }}</td></tr>@empty<tr><td colspan="5" class="muted">Nothing yet.</td></tr>@endforelse
  </tbody></table></div></div>
@endsection
