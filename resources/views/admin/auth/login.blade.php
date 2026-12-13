@extends('layouts.admin-auth')
@section('title', 'Admin sign in')
@section('content')
<h1 class="h2 mb8">Sign in</h1><p class="muted small mb24">Staff only. You will be asked for a two-step code next.</p>
<form method="POST" action="{{ route('admin.login.store', [], false) }}" novalidate>@csrf
  <x-field name="email" type="email" label="Email" required autocomplete="username" autofocus />
  <x-field name="password" type="password" label="Password" required autocomplete="current-password" />
  <button class="btn btn--primary btn--block btn--lg" type="submit" data-loading>Continue</button>
</form>
<p class="center small mt24"><a href="{{ route('admin.password.request', [], false) }}">Forgot password?</a></p>
@endsection
