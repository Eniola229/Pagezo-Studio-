@extends('layouts.auth')
@section('title', __('Verify your email'))
@section('content')
<span class="icon-chip icon-chip--lg mb16"><x-icon name="mail" :size="28" /></span>
<h1>{{ __('Check your inbox') }}</h1>
<p class="muted mt8 mb24">{{ __('We sent a verification link to') }} <strong>{{ $user->email }}</strong>. {{ __('Open it to start using your account.') }}</p>
<form method="POST" action="{{ route('verification.send', [], false) }}">@csrf
  <button class="btn btn--primary btn--block" type="submit" data-loading>{{ __('Resend email') }}</button>
</form>
<form method="POST" action="{{ route('logout', [], false) }}" class="mt16">@csrf
  <button class="btn btn--ghost btn--block" type="submit">{{ __('Log out') }}</button>
</form>
@endsection
