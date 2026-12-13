@extends('layouts.auth')
@section('title', __('Reset your password'))
@section('content')
<h1>{{ __('Reset your password') }}</h1>
<p class="muted mb24">{{ __('Enter your email and we will send you a link to choose a new password.') }}</p>
<form method="POST" action="{{ route('password.email', [], false) }}" novalidate>
  @csrf
  <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" autofocus />
  <button class="btn btn--primary btn--lg btn--block" type="submit" data-loading>{{ __('Send reset link') }}</button>
</form>
<p class="small center mt24"><a href="{{ route('login', [], false) }}">{{ __('Back to log in') }}</a></p>
@endsection
