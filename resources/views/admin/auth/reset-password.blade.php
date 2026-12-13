@extends('layouts.admin-auth')
@section('title', 'Choose a new password')
@section('content')
<h1 class="h2 mb24">Choose a new password</h1>
<form method="POST" action="{{ route('admin.password.update', [], false) }}" novalidate>@csrf
  <input type="hidden" name="token" value="{{ $token }}">
  <x-field name="email" type="email" label="Email" :value="$email" required />
  <x-field name="password" type="password" label="New password" required autocomplete="new-password" />
  <x-field name="password_confirmation" type="password" label="Confirm password" required autocomplete="new-password" />
  <button class="btn btn--primary btn--block" type="submit" data-loading>Save password</button>
</form>
@endsection
