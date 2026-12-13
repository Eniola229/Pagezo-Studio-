@extends('layouts.admin-auth')
@section('title', 'Reset password')
@section('content')
<h1 class="h2 mb8">Reset your password</h1><p class="muted small mb24">Enter your admin email and we will send a reset link.</p>
<form method="POST" action="{{ route('admin.password.email', [], false) }}" novalidate>@csrf
  <x-field name="email" type="email" label="Email" required autofocus />
  <button class="btn btn--primary btn--block" type="submit" data-loading>Send link</button>
</form>
<p class="center small mt24"><a href="{{ route('admin.login', [], false) }}">Back to sign in</a></p>
@endsection
