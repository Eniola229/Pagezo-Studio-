@extends('layouts.auth')
@section('title', __('Create your account'))
@section('content')
<h1>{{ __('Create your account') }}</h1>
<p class="muted mb24">{{ __('Start free. No card needed.') }}</p>
@if(config('services.google.client_id'))
  <a class="btn-social" href="{{ route('google.redirect', [], false) }}"><x-icon name="globe" :size="20" /> {{ __('Sign up with Google') }}</a>
  <div class="divider-text">{{ __('or use your email') }}</div>
@endif
<form method="POST" action="{{ route('register.store', [], false) }}" novalidate>
  @csrf
  <x-field name="name" :label="__('Full name')" required autocomplete="name" autofocus />
  <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" />
  <x-field name="password" type="password" :label="__('Password')" required autocomplete="new-password" :hint="__('At least 8 characters, with letters and numbers.')" />
  <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required autocomplete="new-password" />
  <div class="field">
    <label class="check"><input type="checkbox" name="terms" value="1" required @checked(old('terms'))> <span>{{ __('I agree to the') }} <a href="{{ site_url('/legal/terms') }}" target="_blank" rel="noopener">{{ __('Terms of Service') }}</a> {{ __('and') }} <a href="{{ site_url('/legal/privacy') }}" target="_blank" rel="noopener">{{ __('Privacy Policy') }}</a>.</span></label>
    @error('terms')<span class="error">{{ $message }}</span>@enderror
  </div>
  <div class="field"><label class="check"><input type="checkbox" name="marketing_opt_in" value="1" @checked(old('marketing_opt_in'))> <span>{{ __('Send me product tips and offers (optional).') }}</span></label></div>
  <button class="btn btn--primary btn--lg btn--block" type="submit" data-loading>{{ __('Create account') }}</button>
</form>
<p class="small muted center mt24">{{ __('Already have an account?') }} <a href="{{ route('login', [], false) }}">{{ __('Log in') }}</a></p>
@endsection
