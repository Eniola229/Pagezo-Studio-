@extends('layouts.admin-auth')
@section('title', 'Accept invitation')
@section('content')
@if(! $invitation)
  <x-empty icon="alert-triangle" title="This invitation is no longer valid" text="It may have expired, been used already or been withdrawn. Ask a Super Admin to send a new one." />
  <a class="btn btn--outline btn--block" href="{{ route('admin.login', [], false) }}">Go to sign in</a>
@else
  <h1 class="h2 mb8">Welcome, {{ $invitation->name }}</h1>
  <p class="muted small mb24">You were invited as <strong>{{ $invitation->role_name }}</strong> ({{ $invitation->email }}). Choose a password to create your account. Next you will set up two-step verification.</p>
  <form method="POST" action="{{ route('admin.invitation.accept', $token, false) }}" novalidate>@csrf
    <x-field name="password" type="password" label="Password" required autocomplete="new-password" />
    <x-field name="password_confirmation" type="password" label="Confirm password" required autocomplete="new-password" />
    <button class="btn btn--primary btn--block" type="submit" data-loading>Create account</button>
  </form>
@endif
@endsection
