@extends('layouts.app')
@section('title', __('Profile'))
@section('content')
<div class="page-head"><h1>{{ __('Settings') }}</h1></div>
<div class="subnav-layout">@include('app.settings._nav')
  <form class="card narrow" method="POST" action="{{ route('app.settings.profile.update', [], false) }}" novalidate>
    @csrf @method('PUT')
    <h2 class="h3 mb16">{{ __('Profile') }}</h2>
    <x-field name="name" :label="__('Full name')" :value="$user->name" required autocomplete="name" />
    <x-field name="email" type="email" :label="__('Email')" :value="$user->email" required autocomplete="email" :hint="__('Changing your email means you will need to verify it again.')" />
    <button class="btn btn--primary" type="submit" data-loading>{{ __('Save changes') }}</button>
  </form>
</div>
@endsection
