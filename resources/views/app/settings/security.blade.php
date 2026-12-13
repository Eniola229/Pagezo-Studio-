@extends('layouts.app')
@section('title', __('Security'))
@section('content')
<div class="page-head"><h1>{{ __('Settings') }}</h1></div>
<div class="subnav-layout">@include('app.settings._nav')
<div class="stack g24 narrow">
  <form class="card" method="POST" action="{{ route('app.settings.password', [], false) }}" novalidate>
    @csrf @method('PUT')
    <h2 class="h3 mb16">{{ $user->hasPassword() ? __('Change password') : __('Set a password') }}</h2>
    @if($user->hasPassword())<x-field name="current_password" type="password" :label="__('Current password')" required autocomplete="current-password" />@endif
    <x-field name="password" type="password" :label="__('New password')" required autocomplete="new-password" />
    <x-field name="password_confirmation" type="password" :label="__('Confirm new password')" required autocomplete="new-password" />
    <button class="btn btn--primary" type="submit" data-loading>{{ __('Update password') }}</button>
  </form>

  <div class="card">
    <h2 class="h3 mb8">{{ __('Two-factor authentication') }} @if($user->hasTwoFactor())<span class="badge badge--ok">{{ __('On') }}</span>@endif</h2>
    <p class="muted small mb16">{{ __('Add a second step at login using an authenticator app.') }}</p>
    @if($codes)
      <div class="alert alert--warning"><x-icon name="alert-triangle" /><div><strong>{{ __('Save your recovery codes') }}</strong><p class="small">{{ __('Each code works once. They will not be shown again.') }}</p></div></div>
      <div class="grid cols-2 mono mb16">@foreach($codes as $c)<span>{{ $c }}</span>@endforeach</div>
    @endif
    @if($user->hasTwoFactor())
      <form method="POST" action="{{ route('app.settings.two-factor.disable', [], false) }}" data-confirm="{{ __('Turn off two-factor authentication?') }}">
        @csrf @method('DELETE')
        @if($user->hasPassword())<x-field name="current_password" type="password" :label="__('Current password')" required />@endif
        <button class="btn btn--outline" type="submit">{{ __('Turn off') }}</button>
      </form>
    @elseif($secret)
      <div class="row g24 wrap"><div style="width:180px;background:#fff;padding:8px;border-radius:12px">{!! $qr !!}</div>
        <div class="grow"><p class="small mb8">{{ __('Scan the code with your authenticator app, or enter this key:') }}</p><p class="mono mb16" style="overflow-wrap:anywhere">{{ $secret }}</p>
          <form method="POST" action="{{ route('app.settings.two-factor.confirm', [], false) }}">@csrf
            <x-field name="code" :label="__('6-digit code')" inputmode="numeric" autocomplete="one-time-code" required />
            <button class="btn btn--primary" type="submit" data-loading>{{ __('Confirm and turn on') }}</button></form></div></div>
    @else
      <form method="POST" action="{{ route('app.settings.two-factor.enable', [], false) }}">@csrf<button class="btn btn--primary" type="submit">{{ __('Set up') }}</button></form>
    @endif
  </div>

  <div class="card">
    <h2 class="h3 mb8">{{ __('Devices') }}</h2>
    <p class="muted small mb16">{{ __('Sign out of every other browser and phone where you are logged in.') }}</p>
    <form method="POST" action="{{ route('app.settings.sign-out-everywhere', [], false) }}" data-confirm="{{ __('Sign out everywhere else?') }}">@csrf<button class="btn btn--outline" type="submit"><x-icon name="log-out" :size="18" /> {{ __('Sign out other devices') }}</button></form>
  </div>
</div></div>
@endsection
