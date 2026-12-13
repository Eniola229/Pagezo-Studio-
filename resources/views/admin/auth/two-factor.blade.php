@extends('layouts.admin-auth')
@section('title', 'Two-step verification')
@section('content')
<h1 class="h2 mb8">Two-step verification</h1><p class="muted small mb24">Signing in as {{ $email }}. Enter the 6-digit code from your authenticator app.</p>
<form method="POST" action="{{ route('admin.two-factor.verify', [], false) }}" novalidate>@csrf
  <x-field name="code" label="Authentication code" inputmode="numeric" autocomplete="one-time-code" autofocus />
  <button class="btn btn--primary btn--block" type="submit" data-loading>Verify</button>
  <details class="mt24"><summary class="small strong" style="cursor:pointer">Use a recovery code</summary>
    <div class="mt16"><x-field name="recovery_code" label="Recovery code" autocomplete="off" /><button class="btn btn--outline btn--block" type="submit">Use recovery code</button></div></details>
</form>
<p class="center small mt24"><a href="{{ route('admin.login', [], false) }}">Start over</a></p>
@endsection
