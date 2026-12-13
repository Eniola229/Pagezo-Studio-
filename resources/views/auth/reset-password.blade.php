@extends('layouts.auth')
@section('title', __('Choose a new password'))
@section('content')
<h1>{{ __('Choose a new password') }}</h1>
<form method="POST" action="{{ route('password.update', [], false) }}" class="mt24" novalidate>
  @csrf
  <input type="hidden" name="token" value="{{ $token }}">
  <x-field name="email" type="email" :label="__('Email')" :value="$email" required autocomplete="email" />
  <x-field name="password" type="password" :label="__('New password')" required autocomplete="new-password" />
  <x-field name="password_confirmation" type="password" :label="__('Confirm new password')" required autocomplete="new-password" />
  <button class="btn btn--primary btn--lg btn--block" type="submit" data-loading>{{ __('Save password') }}</button>
</form>
@endsection
