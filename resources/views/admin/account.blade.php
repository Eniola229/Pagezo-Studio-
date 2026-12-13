@extends('layouts.admin')
@section('title', 'My account')
@section('content')
<div class="page-head"><div><h1>My account</h1><p class="muted">{{ $admin->email }} - {{ $role }}</p></div></div>
<div class="stack g24 narrow">
  <form class="card" method="POST" action="{{ route('admin.account.update', [], false) }}">@csrf @method('PUT')
    <h2 class="h3 mb16">Details</h2><x-field name="name" label="Name" :value="$admin->name" required />
    <button class="btn btn--primary" type="submit">Save</button></form>
  <form class="card" method="POST" action="{{ route('admin.account.password', [], false) }}">@csrf @method('PUT')
    <h2 class="h3 mb16">Password</h2>
    <x-field name="current_password" type="password" label="Current password" required autocomplete="current-password" />
    <x-field name="password" type="password" label="New password" required autocomplete="new-password" />
    <x-field name="password_confirmation" type="password" label="Confirm new password" required autocomplete="new-password" />
    <button class="btn btn--primary" type="submit">Change password</button></form>
  <form class="card" method="POST" action="{{ route('admin.account.recovery-codes', [], false) }}" data-confirm="Generate new codes? Your old codes will stop working.">@csrf
    <h2 class="h3 mb8">Recovery codes</h2><p class="small muted mb16">New codes replace the old ones and are shown once.</p>
    <x-field name="password" type="password" label="Confirm your password" required autocomplete="current-password" />
    <button class="btn btn--outline" type="submit">Generate new codes</button></form>
  <form class="card" method="POST" action="{{ route('admin.account.sessions.destroy', [], false) }}" data-confirm="Sign out all other devices?">@csrf @method('DELETE')
    <h2 class="h3 mb8">Sessions</h2><p class="small muted mb16">Sign out every other browser where you are logged in.</p>
    <button class="btn btn--outline" type="submit"><x-icon name="log-out" :size="18" /> Sign out other devices</button></form>
</div>
@endsection
