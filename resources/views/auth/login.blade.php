@extends('layouts.auth')
@section('title', __('Log in'))
@section('content')
<h1>{{ __('Welcome back') }}</h1>
<p class="muted mb24">{{ __('Log in to continue creating.') }}</p>
@if(config('services.google.client_id'))
  <a class="btn-social" href="{{ route('google.redirect', [], false) }}"><x-icon name="globe" :size="20" /> {{ __('Continue with Google') }}</a>
  <div class="divider-text">{{ __('or use your email') }}</div>
@endif
<form method="POST" action="{{ route('login.store', [], false) }}" novalidate>
  @csrf
  <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" autofocus />
  <x-field name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
  <div class="row between wrap g12 mb16">
    <label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> <span>{{ __('Keep me logged in') }}</span></label>
    <a class="small" href="{{ route('password.request', [], false) }}">{{ __('Forgot password?') }}</a>
  </div>
  <button class="btn btn--primary btn--lg btn--block" type="submit" data-loading>{{ __('Log in') }}</button>
</form>
<p class="small muted center mt24">{{ __('New to :app?', ['app' => $brand['name']]) }} <a href="{{ route('register', [], false) }}">{{ __('Create an account') }}</a></p>
@endsection
