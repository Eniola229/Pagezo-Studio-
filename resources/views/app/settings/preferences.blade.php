@extends('layouts.app')
@section('title', __('Preferences'))
@section('content')
<div class="page-head"><h1>{{ __('Settings') }}</h1></div>
<div class="subnav-layout">@include('app.settings._nav')
  <form class="card narrow" method="POST" action="{{ route('app.settings.preferences.update', [], false) }}" novalidate>
    @csrf @method('PUT')
    <h2 class="h3 mb16">{{ __('Preferences') }}</h2>
    <div class="field"><label class="label" for="locale">{{ __('Language') }}</label>
      <select class="select" id="locale" name="locale">@foreach($pz['languages'] as $code => $l)<option value="{{ $code }}" @selected(old('locale', $user->locale ?? $pz['locale']) === $code)>{{ $l['native'] }} ({{ $l['name'] }})</option>@endforeach</select></div>
    <div class="field"><label class="label" for="display_currency">{{ __('Currency') }}</label>
      <select class="select" id="display_currency" name="display_currency">@foreach($pz['currencies'] as $code => $c)<option value="{{ $code }}" @selected(old('display_currency', $user->display_currency ?? $pz['currency']) === $code)>{{ $code }} - {{ $c['name'] }}</option>@endforeach</select></div>
    <div class="field"><label class="label" for="theme">{{ __('Appearance') }}</label>
      <select class="select" id="theme" name="theme">@foreach(['system' => __('System'), 'light' => __('Light'), 'dark' => __('Dark')] as $v => $l)<option value="{{ $v }}" @selected(old('theme', $user->theme ?? $pz['theme']) === $v)>{{ $l }}</option>@endforeach</select></div>
    <x-field name="country" :label="__('Country code')" :value="$user->country" maxlength="2" :hint="__('Two letters, for example NG. Used to pick your currency.')" />
    <x-field name="timezone" :label="__('Time zone')" :value="$user->timezone" placeholder="Africa/Lagos" />
    <div class="field"><label class="check"><input type="checkbox" name="marketing_opt_in" value="1" @checked(old('marketing_opt_in', $user->marketing_opt_in))> <span>{{ __('Send me product tips and offers.') }}</span></label></div>
    <div class="field"><label class="check"><input type="checkbox" name="tracking_opt_out" value="1" @checked(old('tracking_opt_out', $user->tracking_opt_out))> <span>{{ __('Do not share my activity for ad measurement.') }}</span></label><span class="hint">{{ __('We never send your activity to ad platforms when this is on.') }}</span></div>
    <button class="btn btn--primary" type="submit" data-loading>{{ __('Save preferences') }}</button>
  </form>
</div>
@endsection
