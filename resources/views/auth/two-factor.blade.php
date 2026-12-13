@extends('layouts.auth')
@section('title', __('Two-step verification'))
@section('content')
<h1>{{ __('Two-step verification') }}</h1>
<p class="muted mt8 mb24">{{ __('Enter the 6-digit code from your authenticator app.') }}</p>
<form method="POST" action="{{ route('two-factor.verify', [], false) }}" novalidate>
  @csrf
  <x-field name="code" :label="__('Authentication code')" inputmode="numeric" autocomplete="one-time-code" autofocus />
  <button class="btn btn--primary btn--lg btn--block" type="submit" data-loading>{{ __('Verify') }}</button>
  <details class="mt24"><summary class="small strong" style="cursor:pointer">{{ __('Use a recovery code instead') }}</summary>
    <div class="mt16"><x-field name="recovery_code" :label="__('Recovery code')" autocomplete="off" /><button class="btn btn--outline btn--block" type="submit">{{ __('Use recovery code') }}</button></div>
  </details>
</form>
<p class="center mt16"><a class="small" href="{{ route('login', [], false) }}">{{ __('Back to log in') }}</a></p>
@endsection
