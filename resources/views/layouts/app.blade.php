<!DOCTYPE html>
<html lang="{{ $pz['locale'] ?? 'en' }}" dir="{{ $pz['dir'] ?? 'ltr' }}">
<head>
@include('partials.head')
<link rel="stylesheet" href="{{ pz_asset('css/site.css') }}">
<link rel="stylesheet" href="{{ pz_asset('css/app.css') }}">
<meta name="robots" content="noindex, nofollow">
@stack('head')
</head>
<body class="app-body">
<a class="skip-link" href="#main">{{ __('Skip to content') }}</a>
@php($nav = [
  ['app.home', 'home', __('Home')],
  ['app.projects.index', 'folder', __('Projects')],
  ['app.tools.index', 'sparkles', __('Create')],
  ['app.library.index', 'image', __('Library')],
  ['app.billing', 'credit-card', __('Billing')],
])
<div class="shell">
  <aside class="rail" aria-label="{{ __('Main') }}">
    <x-brand :href="app_route('app.home')" class="rail-brand" />
    @foreach($nav as [$r, $i, $l])
      <a class="rail__item {{ request()->routeIs($r, str_replace('.index', '.*', $r)) ? 'is-active' : '' }}" href="{{ route($r, [], false) }}" @if(request()->routeIs($r)) aria-current="page" @endif><x-icon :name="$i" :size="22" /><span>{{ $l }}</span></a>
    @endforeach
    <div class="rail__spacer"></div>
    <a class="rail__item {{ request()->routeIs('app.settings.*') ? 'is-active' : '' }}" href="{{ route('app.settings.profile', [], false) }}"><x-icon name="settings" :size="22" /><span>{{ __('Settings') }}</span></a>
  </aside>
  <div class="main">
    <header class="topbar">
      <button type="button" class="btn btn--ghost btn--icon btn--sm menu-toggle" data-shell-toggle aria-label="{{ __('Menu') }}"><x-icon name="menu" /></button>
      <div class="grow"></div>
      <div class="topbar__right">
        @include('partials.globe-button')
        <a class="btn btn--soft btn--sm hide-sm" href="{{ route('app.billing', [], false) }}"><x-icon name="coins" :size="16" /> {{ number_format(auth()->user()->creditBalance()) }} {{ __('credits') }}</a>
        <div class="dropdown">
          <button type="button" class="btn btn--ghost btn--icon btn--sm" data-menu aria-expanded="false" aria-label="{{ __('Account') }}"><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></button>
          <div class="menu">
            <div class="menu__label">{{ auth()->user()->email }}</div>
            <a href="{{ route('app.settings.profile', [], false) }}"><x-icon name="user" :size="18" /> {{ __('Profile') }}</a>
            <a href="{{ route('app.settings.security', [], false) }}"><x-icon name="shield" :size="18" /> {{ __('Security') }}</a>
            <hr>
            <form method="POST" action="{{ route('logout', [], false) }}">@csrf<button type="submit"><x-icon name="log-out" :size="18" /> {{ __('Log out') }}</button></form>
          </div>
        </div>
      </div>
    </header>
    <main id="main" class="page">
      @include('components.flash')
      @yield('content')
    </main>
  </div>
</div>
@include('partials.support-widget')
@include('partials.prefs-modal')
<script src="{{ pz_asset('js/pagezo.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>
<script src="{{ pz_asset('js/uploader.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>
@stack('scripts')
</body>
</html>
