@extends('layouts.admin-auth')
@section('title', 'Set up two-step verification')
@section('content')
<h1 class="h2 mb8">Set up two-step verification</h1>
<p class="muted small mb16">Admin accounts must use an authenticator app. Scan this code with Google Authenticator, 1Password, Authy or similar, then enter the current 6-digit code.</p>
<div style="width:200px;margin:0 auto 16px;background:#fff;padding:10px;border-radius:12px">{!! $qr !!}</div>
<p class="small center mb16">Cannot scan? Enter this key: <span class="mono" style="overflow-wrap:anywhere">{{ $secret }}</span></p>
<form method="POST" action="{{ route('admin.two-factor.confirm', [], false) }}" novalidate>@csrf
  <x-field name="code" label="6-digit code" inputmode="numeric" autocomplete="one-time-code" required />
  <button class="btn btn--primary btn--block" type="submit" data-loading>Confirm and continue</button>
</form>
@endsection
